-- A child's site is at {class code}.<main host>/{name}/, so its name (sites.slug)
-- only has to be unlike the other names in the same class: two classes can
-- each have an "eve". The name stops being unique across the whole table;
-- SiteManagement keeps it unique within a class.
--
-- Until this is applied the site keeps working: a name that is free in the
-- class but taken in another is simply given a number ("eve-2"), as before.

ALTER TABLE sites DROP INDEX slug, ADD INDEX idx_sites_slug (slug);
