<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SiteResolverTest extends TestCase
{
    private const MAIN = 'scarsdalemath.com';

    private array $eve = ['id' => 7, 'user_id' => 3, 'slug' => 'eve', 'domain' => 'puzzles.everosenthal.com', 'title' => 'Eve'];
    private array $milton = ['id' => 8, 'user_id' => 4, 'slug' => 'milton', 'domain' => null, 'title' => 'Milton'];

    private function bySlug(string $slug): ?array
    {
        return ['eve' => $this->eve, 'milton' => $this->milton][$slug] ?? null;
    }

    private function byDomain(string $domain): ?array
    {
        return $domain === 'puzzles.everosenthal.com' ? $this->eve : null;
    }

    private function resolve(string $host, string $path, string $main = self::MAIN): array
    {
        return SiteResolver::resolve($host, $path, fn(string $s) => $this->bySlug($s), fn(string $d) => $this->byDomain($d), $main);
    }

    public function testFirstPathSegmentNamesTheSiteOnTheMainHost(): void
    {
        $r = $this->resolve(self::MAIN, 'milton/puzzles/the-ribbon-loop/');
        $this->assertSame(8, $r['site']['id']);
        $this->assertSame('/milton', $r['base_path']);
        $this->assertFalse($r['is_custom_domain']);
        $this->assertSame('puzzles/the-ribbon-loop', $r['path']);

        $r = $this->resolve('www.' . self::MAIN, '/Eve');
        $this->assertSame(7, $r['site']['id'], 'slug lookup is case-insensitive, with or without slashes');
        $this->assertSame('/eve', $r['base_path']);
        $this->assertSame('', $r['path']);
    }

    public function testMainHostRootAndUnknownSlugsResolveToNoSite(): void
    {
        $r = $this->resolve(self::MAIN, '');
        $this->assertNull($r['site']);
        $this->assertSame('', $r['path'], 'an empty path is the directory of sites');

        $r = $this->resolve(self::MAIN, 'nobody/puzzles/');
        $this->assertNull($r['site']);
        $this->assertSame('nobody/puzzles', $r['path'], 'the whole path is kept so the router can 404');

        $this->assertNull($this->resolve(self::MAIN, 'Not A Slug/x')['site']);
        $this->assertNull($this->resolve(self::MAIN, '../etc')['site']);
    }

    public function testCustomDomainServesItsSiteAtTheRoot(): void
    {
        $r = $this->resolve('Puzzles.EveRosenthal.com:443', 'puzzles/the-ribbon-loop/');
        $this->assertSame(7, $r['site']['id']);
        $this->assertSame('', $r['base_path']);
        $this->assertTrue($r['is_custom_domain']);
        $this->assertSame('puzzles/the-ribbon-loop', $r['path']);

        $r = $this->resolve('puzzles.everosenthal.com', 'milton/');
        $this->assertSame(7, $r['site']['id'], 'on a custom domain the path is never another site');
        $this->assertSame('milton', $r['path']);
    }

    public function testSubdomainsAreNoLongerServedAndGoToTheMainHost(): void
    {
        // A site's old subdomain is read like the main host, by path: it is not that site's address any more.
        $r = $this->resolve('Milton.ScarsdaleMath.com', 'puzzles/the-ribbon-loop/');
        $this->assertNull($r['site']);
        $this->assertFalse($r['is_custom_domain']);
        $r = $this->resolve('milton.scarsdalemath.com', 'eve/about');
        $this->assertSame([7, '/eve', false], [$r['site']['id'], $r['base_path'], $r['is_custom_domain']]);
        $this->assertArrayNotHasKey('is_subdomain', $r);

        // What Application::init() does with such a request: a page of the child's site goes under /{slug}/ ...
        $to = static fn(string $host, ?string $sitePath, string $uri): ?string => SiteResolver::retiredSubdomainUrl($host, self::MAIN, $sitePath, $uri);
        $this->assertSame('https://scarsdalemath.com/milton/', $to('milton.scarsdalemath.com', '', '/'));
        $this->assertSame('https://scarsdalemath.com/milton/puzzles/the-ribbon-loop/', $to('Milton.ScarsdaleMath.com:443', 'puzzles/the-ribbon-loop/', '/puzzles/the-ribbon-loop/'));
        $this->assertSame('https://scarsdalemath.com/milton/lightning/game/?level=3', $to('milton.scarsdalemath.com', 'lightning/game', '/lightning/game/?level=3'));
        // ... and any other page keeps its own address.
        $this->assertSame('https://scarsdalemath.com/manage/class.php?class_id=1', $to('brian.scarsdalemath.com', null, '/manage/class.php?class_id=1'));
        $this->assertSame('https://scarsdalemath.com/login.php', $to('brian.scarsdalemath.com', null, '/login.php'));
        // A subdomain of one of the site's other names goes to that name.
        $this->assertSame('https://icecreammath.com/eve/', SiteResolver::retiredSubdomainUrl('eve.icecreammath.com', 'icecreammath.com', '', '/'));
        // Nothing else is sent anywhere: the main host, www, a custom domain, a deeper name, localhost.
        foreach (['scarsdalemath.com', 'www.scarsdalemath.com', 'puzzles.everosenthal.com', 'a.b.scarsdalemath.com', 'localhost'] as $host) {
            $this->assertNull($to($host, '', '/'), $host);
        }
        $this->assertNull(SiteResolver::retiredSubdomainUrl('eve.localhost', 'localhost', '', '/'));
    }

    public function testSubdomainSlugOnlyReadsOneValidLabelUnderTheMainHost(): void
    {
        $this->assertSame('eve', SiteResolver::subdomainSlug('eve.scarsdalemath.com:443', self::MAIN));
        $this->assertSame('the-twins', SiteResolver::subdomainSlug('The-Twins.scarsdalemath.com', self::MAIN));
        foreach (['scarsdalemath.com', 'www.scarsdalemath.com', 'a.b.scarsdalemath.com', 'eve.example.org',
                  'evescarsdalemath.com', '-x.scarsdalemath.com', ''] as $host) {
            $this->assertNull(SiteResolver::subdomainSlug($host, self::MAIN), $host);
        }
        $this->assertNull(SiteResolver::subdomainSlug('eve.localhost', 'localhost'), 'no subdomains of localhost');
        $this->assertNull(SiteResolver::subdomainSlug('eve.scarsdalemath.com', ''));
    }

    public function testWwwPrefixedCustomDomainResolvesToTheSameSite(): void
    {
        $r = $this->resolve('www.puzzles.everosenthal.com', '');
        $this->assertSame(7, $r['site']['id']);
        $this->assertTrue($r['is_custom_domain']);
    }

    public function testAnUnclaimedHostnameBehavesLikeTheMainHost(): void
    {
        $r = $this->resolve('localhost:8080', 'eve/about');
        $this->assertSame(7, $r['site']['id']);
        $this->assertSame('/eve', $r['base_path']);
        $this->assertFalse($r['is_custom_domain']);
        $this->assertSame('about', $r['path']);

        $this->assertNull($this->resolve('example.org', '')['site']);
        $this->assertNull($this->resolve('', '')['site']);
    }

    public function testCanonicalHomeUrlPrefersTheCustomDomain(): void
    {
        $this->assertSame('https://puzzles.everosenthal.com/', SiteResolver::canonicalHomeUrl($this->eve));
        $pathOnly = SiteResolver::canonicalHomeUrl($this->milton);
        $this->assertStringEndsWith('/milton/', $pathOnly);
        $this->assertMatchesRegularExpression('#^https?://#', $pathOnly);
    }

    public function testUrlBuildersForTheParentsOfAPuzzle(): void
    {
        $this->assertSame('/eve/', SiteResolver::homeUrl('/eve'));
        $this->assertSame('/', SiteResolver::homeUrl(''));
        $this->assertSame('/eve/puzzles/', SiteResolver::archiveUrl('/eve'));
        $this->assertSame('/eve/puzzles/the-ribbon-loop/', SiteResolver::puzzleUrl('/eve', 'the-ribbon-loop'));
        $this->assertSame('/puzzles/the-ribbon-loop/', SiteResolver::puzzleUrl('', 'the-ribbon-loop'));
        $this->assertSame('/about/', SiteResolver::aboutUrl(''));
        $this->assertSame('/eve/rss.xml', SiteResolver::feedUrl('/eve'));
    }

    public function testParseSitePathNamesEachPage(): void
    {
        $this->assertSame(['page' => 'home'], SiteResolver::parseSitePath(''));
        $this->assertSame(['page' => 'archive'], SiteResolver::parseSitePath('puzzles/'));
        $this->assertSame(['page' => 'puzzle', 'slug' => 'the-ribbon-loop'], SiteResolver::parseSitePath('/puzzles/the-ribbon-loop/'));
        $this->assertSame(['page' => 'about'], SiteResolver::parseSitePath('about'));
        $this->assertSame(['page' => 'feed'], SiteResolver::parseSitePath('rss.xml'));
        $this->assertSame(['page' => 'leaderboard'], SiteResolver::parseSitePath('leaderboard/'));
        $this->assertSame('/eve/leaderboard/', SiteResolver::leaderboardUrl('/eve'));
        $this->assertSame(['page' => 'puzzle_leaderboard'], SiteResolver::parseSitePath('leaderboard/puzzles/'));
        $this->assertSame('/eve/leaderboard/puzzles/', SiteResolver::puzzleLeaderboardUrl('/eve'));
        $this->assertSame(['page' => 'team_leaderboard'], SiteResolver::parseSitePath('leaderboard/teams/'));
        $this->assertSame('/leaderboard/teams/', SiteResolver::teamLeaderboardUrl(''));
        $this->assertNull(SiteResolver::parseSitePath('leaderboard/other'));
        $this->assertSame(['page' => 'lightning'], SiteResolver::parseSitePath('lightning/'));
        foreach (['leaderboard', 'history', 'learn', 'worksheet'] as $sub) {
            $this->assertSame(['page' => 'lightning_' . $sub], SiteResolver::parseSitePath('lightning/' . $sub . '/'));
        }
        $this->assertNull(SiteResolver::parseSitePath('lightning/other'));
        $this->assertSame('/eve/lightning/', SiteResolver::lightningUrl('/eve'));
        $this->assertSame('/lightning/?skills=square_5%2Ctimes_11', SiteResolver::lightningUrl('', ['square_5', 'times_11']));
        $this->assertSame('/eve/lightning/leaderboard/', SiteResolver::lightningLeaderboardUrl('/eve'));
        $this->assertSame('/eve/lightning/game/', SiteResolver::lightningGameUrl('/eve'));
        $this->assertSame('/lightning/game/?level=7', SiteResolver::lightningGameUrl('', 7));
        $this->assertSame(['page' => 'lightning_game'], SiteResolver::parseSitePath('lightning/game/'));
        $this->assertSame(['page' => 'lightning_levels'], SiteResolver::parseSitePath('lightning/levels/'));
        $this->assertSame(['page' => 'lightning_trophies'], SiteResolver::parseSitePath('lightning/trophies/'));
        $this->assertSame('/eve/lightning/trophies/', SiteResolver::lightningTrophiesUrl('/eve'));
        $this->assertSame('/eve/lightning/levels/?level=3', SiteResolver::lightningLevelsUrl('/eve', 3));
        $this->assertSame('/eve/lightning/?skills=level_1', SiteResolver::lightningUrl('/eve', ['level_1']));
        $this->assertSame('/lightning/history/?who=7', SiteResolver::lightningHistoryUrl('', 7));
        $this->assertSame('/eve/lightning/learn/?skill=times_11', SiteResolver::lightningLearnUrl('/eve', 'times_11'));
        $this->assertSame('/eve/lightning/worksheet/?skill=times_11', SiteResolver::lightningWorksheetUrl('/eve', 'times_11'));
        $this->assertTrue(Slugger::isReserved('lightning'));
        $this->assertNull(SiteResolver::parseSitePath('nothing-here'));
        $this->assertNull(SiteResolver::parseSitePath('puzzles/Bad Slug'));
        $this->assertNull(SiteResolver::parseSitePath('puzzles/a/b'));
        $this->assertNull(SiteResolver::parseSitePath('about/more'));
    }

    public function testTheSiteCanAnswerToASecondMainHost(): void
    {
        $aliases = 'icecreammath.com, Example.org';
        foreach ([
            'scarsdalemath.com' => 'scarsdalemath.com',
            'eve.scarsdalemath.com' => 'scarsdalemath.com',
            'icecreammath.com' => 'icecreammath.com',
            'www.icecreammath.com' => 'icecreammath.com',
            'eve.icecreammath.com' => 'icecreammath.com',
            'EVE.IceCreamMath.com' => 'icecreammath.com',
            'example.org' => 'example.org',
            'noticecreammath.com' => 'scarsdalemath.com',
            'icecreammath.com.evil.test' => 'scarsdalemath.com',
            'puzzles.somewhere.test' => 'scarsdalemath.com',
            '' => 'scarsdalemath.com',
        ] as $host => $main) {
            $this->assertSame($main, main_host_for((string)$host, 'ScarsdaleMath.com', $aliases), "'$host'");
        }
        $this->assertSame('icecreammath.com', main_host_for('eve.icecreammath.com', 'scarsdalemath.com', ['icecreammath.com']));
        $this->assertSame('scarsdalemath.com', main_host_for('icecreammath.com', 'scarsdalemath.com', ''), 'no aliases configured');

        $eve = ['id' => 1, 'slug' => 'eve', 'domain' => null];
        $bySlug = static fn(string $slug): ?array => $slug === 'eve' ? $eve : null;
        $none = static fn(string $domain): ?array => null;
        $front = SiteResolver::resolve('icecreammath.com', '', $bySlug, $none, main_host_for('icecreammath.com', 'scarsdalemath.com', $aliases));
        $this->assertNull($front['site'], 'the alias itself is the front page');
    }
}
