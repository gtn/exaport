### v5.2 (2026121600) ###
* Course Category and Collection presets now save in place and show save feedback.
* Collection presets have a dedicated tab for editing the title and description.
* Added a Notify teachers option for shared Collection presets.

### v5.2 (2026121400) ###
* Added Save and notify for Pages shared directly or through a Category. Regular saves stay quiet. Notifications name the saved Page and link directly to it.
* Added a Notify teachers option to course Category presets for newly distributed Categories.
* Updated Always notify when sharing to apply to existing shares. Individual notification preferences take effect again when the setting is turned off.
* Added editing for owned Categories from Flat My Portfolio, with active filters restored after Save or Cancel.

### v5.2 (2026120700) ###
* Added optional PDF export from My Portfolio and shared Categories, with a preview and a single merged download.
* Added an optional Upload a file shortcut that starts a Page with its title and attachment filled in. Updated the My Portfolio help and tour.
* Added site-wide Category template distribution for eligible students, with a preview and background processing.
* Added admin controls to hide Short description in the Page editor and enforce the default Portfolio layouts.
* Improved My Portfolio sorting and Category filtering, added Category badges in Details, and identified Pages contributed by other users. Added sortable columns in My shares.
* Displayed legacy file, link, and note entries as Pages and sped up shared portfolio lookups.

### v5.2 (2026112600) ###
* Improve filtering and sorting in the sharing overviews. Add "My Students" and "Category copying" to "Shared with Me".
* Keep shared Category links working when the legacy tab is hidden and limit browsing and copying to the authorized tree.
* Revoke Collection email links when sharing is turned off or recipients are removed.
* Keep My Portfolio available always and remove its visibility setting.
* Update German translations and add informal German (`de_du`).

### v5.2 (2026111802) ###
* Remove Exaport-owned Exacomp links on uninstall so reinstalled items do not inherit old competencies.

### v5.2 (2026111800) ###
* Clarify content-dialog actions and upload instructions in English, German, Dutch and French; show saving guidance in field help.
* Use one upload tour for creating and editing items, with shared completion.
* Place Thumbnail at the end of Metadata, after Results and learnings.

### v5.2 (2026111601) ###
* Content and competency changes now remain pending until the main item Save, including when creating an item.
* Save only applied content blocks and competency selections, preserving untouched changes from other clients. Later saves replace earlier edits to the same block.
* Keep submitted sharing choices through validation errors and loading retries; wait for an unknown active selection before saving.
* Revised upload tours explain the new workflow and are shown again to users who completed the original guides.

### v5.2 (2026111600) ###
* Added native Moodle User tours explaining how to create an item and upload documents through Content.

### v5.2 (2026111000) ###
* Supports Moodle 4.5 LTS and later.
* Added linked personal information, CV, and badge content to items.
* Course view templates now include layouts, headings, and formatted text.
* Added optional course-based naming of copied category templates.
* Added configurable default item layouts and optional category thumbnails.
* Improved sharing performance, recipient filtering, and group-sharing controls.
* Improved shared category lists and fixed tooltips on Moodle 4 and 5.
* Improved legacy file migration and administrator issue reporting.
* Fixed Exacomp resubmission handling and minor display issues.

### v5.2 (2026102100) ###
* Requires Moodle 5.2.
* Reworked portfolio items to support multiple ordered text, link, and file content blocks. Blocks can be added, edited, and deleted through modal forms, including rich text with embedded files.
* Reorganized item editing into collapsible sections for settings, content, competencies, and sharing.
* Added immediate saving of competency selections, clearer competency summaries and badges, and improved comment display. Existing competency assignments are preserved when editing.
* Unified sharing controls for items, categories, and views, with clearer status indicators and consistent saving. Turning off "Enable sharing" makes the view private, overriding all individual sharing options.
* Structured blocks are now the authoritative item-content model for rendering, thumbnails, copying, imports, exports, integrations, privacy, and deletion. Ordinary legacy rendering and legacy copy writes have been removed; schema cleanup and removal of remaining compatibility code are deferred.
* Portfolio cards now show image thumbnails again, using custom item icons or attached images and respecting sharing permissions.
* Automatically migrate existing item links and files to structured blocks. Migration moves meaningful parent URLs and actual legacy `item_file` files, verifies copied file contents before deleting legacy sources, and keeps migrated OEZ/ePOP items visible.
* Migration is restart-safe, uses one transaction per item, processes up to 500 items per batch, and renews the 1,800-second timeout for every non-empty batch.
* Preserve historical attachment metadata during migration, edits, and copies without treating it as active content or a migration/audit warning.
* Added a read-only administrator item-content audit with historical migration results, optional item filtering, and JSON download.
* Reworked SCORM ZIP export/import to preserve structured content, embedded files, block order, and nested paths. Exports include uncategorized root items and respect collection and owner restrictions.
* ZIP exports now use relative directory entries. Imports accept the historical `/categories/` marker while rejecting unsafe paths before extraction.
* Fixed item and category copying to preserve structured content while assigning new item identities. Centralized deletion cleans up content blocks, files, and related records.
* Strengthened item editing, competency selection, webservice ownership checks, and upload quota enforcement.
* Item attachment delivery sanitizes HTML across pluginfile and compatibility routes, enforces shared-view item membership, and versions structured file URLs by content hash. Fixed authenticated download URLs.
* Fixed uncategorized root items missing from the all-items webservice.
* Fixed privacy export and deletion handling for course data on Moodle 4.2 and later, including structured content and files.
* Prevent duplicate course template and distribution-setting backups when a course contains multiple Exaport blocks. Course backups continue to exclude personal portfolio items and files.
* Optional Exacomp integration requires Exacomp 2026101903 or later. Update Exacomp first, then Exaport, or deploy both together.

### v5.1 (2026090800) ###
* Unified sharing overhaul for items, views, and categories, including consistent access checks, audience resolution, sharing indicators, notifications, and overview pages.
* Items can now be shared directly.
* Added category and item sharing improvements, category-parent selection safeguards, and refined details layouts, icons, tables, and responsive styling.

### v5.1 (2026080600) ###
* Added views alongside portfolio items.
* Added category assignment and category-based sharing for views.
* Added filtering, sorting, and searchable category navigation in shared categories view.
* Improved sharing indicators and tooltips.

### v5.1 (2026071003) ###
* Backwards compatibility: the three dots menue in exaport works with bootstrap 4 as well as boostrap 5.
* Remove drag and drop functionality in flat mode. Refine layout, cursor, clickability in view_items.php

### v5.1 (2026070700) ###
* New feature: Categories can now be shared externally via a public hash-URL, just like views. Supports both folder and flat layout for external visitors.
* Bugfixes and minor security improvements (XSS escaping, deprecated PHP usage)


### v5.1 (2026062400) ###
* Rework: Categories and items now don't have a 1:m relationship but an m:n relationship. This allows users to assign multiple categories to a single item and vice versa. The database schema has been updated accordingly, and the UI has been adjusted to support multi-category selection.
* New feature: Flat view of the categories, added to the previously existing folder view.
* New filters: Real-time search and multi-select category filters in flat/folder layouts
* Improvement: Persistent filter state and user preference storage
* Improvement: Updated modal API for better Moodle 4.x compatibility
* New feature: Notifications for shared categories, just like they already existed for shared views.
* Moodle 5.2 compatibility: badges award API refactored

### v5.1 (2026052800) ###
* New admin setting: Administrators can now individually show or hide each navigation area (Why ePortfolio, My CV, My Portfolio Artefacts, My Views, Shared Portfolios, Shared Categories, Import/Export, Preset Structure) via the plugin settings page. Hidden areas are blocked from user access.
* New admin setting: The Moodle course navigation bar (Course, Participants, Grades, etc.) can be hidden on all Exaport pages for a cleaner interface.
* New feature: Users can now edit their own comments on portfolio items. An "Edit" link appears next to the existing "Delete" link.
* Bugfix: View layout was being overwritten by layout_settings in some cases.

### v5.1 (2026052200) ###
* category link added: You can now create a link by name that leads every user to their own exaquest-category with that name
* importing assignments into exaportfolio now adds the feedbackfiles of teachers as well. General rework of this import. Security fixes / respecting settings like "dont show graders name" from moodle settings.
* category distribution mechanism added: teachers can create predefined exaportfolio categories and distribute them to students. Either manually, or on enrolment. Students can then use these categories to organize their portfolio items. This allows teachers to guide students in structuring their portfolios and ensures consistency across the class. On creation, a sharing can be set, but later teachers can not alter the categories or the sharing settings of their students. Teachers can fully create their own categories they want to distribute, or choose from predefined templates.
* the categorydistribution mechanism has also been developed for views, so teachers can create predefined views and distribute them to students.
* bugfix: added fields like project_description to block_exaportitem for all installations that have been first installed in a certain timeframe
* bugfix: missing navbar in view_items has been added.
* Display skills of shared items
* block editing logic refactored a
* europass xml new version

### v5.1 (2026021300) ###
* **New Feature**: Teacher feedback files are now automatically included when importing assignment submissions to portfolio
* Assignment import now includes feedback files from teachers as comments on portfolio items
* **Security Enhancement**: Added comprehensive permission checks and validation for feedback file access following Moodle capability system

### v5.1 (2026020500) ###
* Use same version as latest moodle release

### v4.6.7 (2026010804) ###
* bugfixes

### v4.6.7 (2025112700) ###
* security fixes
* reworked sharing-notifications for views: one notification for sharing, one for updating shared notification
* added admin setting to enable automatically notifying when sharing views

### v4.6.7 (2025092300) ###
* new icons
* Deprecations & Bugfixes

### v4.6.7 (2025070800) ###
*europass updates
*deprecation notes
*small fixes

### v4.6.7 (2025012800) ###

*europass profile image bug

### v4.6.7 (2025012100) ###

*europass export changes

### v4.6.7 (2024121200) ###

*webservices dakora+ bugfixes
*pdf feature for shared view
*show view page in diggr+
*new diggr+ webservices

### v4.6.7 (2024101700) ###

*scorm export rework

### v4.6.7 (2024072300) ###

*small fixes

### v4.6.7 (2024062700) ###

*fetch string problem fixed

### v4.6.7 (2024062100) ###

*update problem fixed
*PHP8 deprecations
*small fix for the new user

### v4.6.7 (2024060600) ###

New features:
*added block_exaport_disable_externaccess: Disables the "External Access" sharing option for views. (This allows administrators to control external sharing permissions.)
*added block_exaport_disable_shareemails: Disables the "Share by Email" sharing option for views. (This allows administrators to control email sharing permissions.)
*block_exaport_disable_external_comments: Disables comment sharing in external views. (This allows administrators to control comment visibility on externally shared portfolios.)
*Added "Why ePortfolio?" section to explain its purpose and usage.

Improvements:
*simlipied the process of creating "My views"
*removed multiple sections for personal information and consolidated them into a single section. The "About Me" field now automatically pulls data from the CV section but also allows for customization.
*improved layouts of "My artefacts", and "My views"
*introduced a single, versatile artifact type that allows users to add various content options.

### v4.6.7 (2023121200) ###

* moodle 4.3 compatibility
* dakora, possibility of multiple assignments
* allow as_pdf=1 for diggr+ files
* fix issues when creating a pdf from exaport-views

### v4.6.7 (2023091600) ###

* php8 fixes
* fix several bugs with exaport view editing

### v4.6.7 (2023071500) ###

* Webservice Bufixing for Dakora+

### v4.6.7 (2022112100) ###

* Moodle Codestyle fixes

### v4.6.7 (2022092800)  ###

* Increase downwards compatibility
* Privacy API integration,
* GDPR backward compability fixes

### v4.6.7 (2022092800) ###

* Privacy API integration, GDPRs

### v4.6.7 (2022090200) ###

* Moodle 4.0 compatibility
* securty fixes, deleted old code

### v4.6.4 (2020011700) ###

* Upgrade-bugfix
* minor adjustments for Dakora-app
* changes of wording
* ipad-view optimization
* updates for Moodle 3.8
* shared category bugfix

### v4.6.3 ###

* update of javascript library to use dynamic drag&drop in views
* bug correction in automatic adding of artifacts to views
* update of export to Europass
* multiple files in "file" artifact are now possible

### v4.6.1 ###

* new Webservice token.php

### v4.6.0 ###

* bugfixes
* moodle3.3 update

### v4.5.1 ###

* bugfixes

### 2016-09-21 Version 4.5.0: ###

* bugfixes
* usability improvements

### 2016-07-12 Version 4.4.2: ###

* integration with moodle cohorts

### 2016-04-26 Version 4.4.1 ###

* export directory structure
* usability improvements

### 2015-10-30 Version 4.3 ###

* eLove Webservices

### 2015-09-06 Version 4.2 ###

* admin configuration option for userquota and max upload filesize
* resume with competencies, skills and badges
* export xml to europass
* group publishing functionality
* passthrough to Mahara functionality (needed for eLove-app)
* view preview
* external category sharing functionality
* autosharing option
* autogenerated views from artefacts
* Chinese language file added

### 2013-16-11 Version 4.1 ###

* Thank you to Silvia Alcaraz-Dominguez from Universitat de Barcelona (Faculty of Pedagogy) for translating the module to Catalan Usability-enhancements - grouping of published views

### 2013-10-09 Version 4.1 ###

* new my portfolio area - no more categories, tiles, print-version new shared views better integration of external content in views (can be added as artefacts)

### 2013-05-03 Version 4.0.5 ###

* link items can be commented in views, size for pop up for artefact selection increases dynamically

### 2013-03-22 Version 4.0.5 ###

* implemented multiple categories, new views-concept (mahara-style), access for smartphone-app epop (www.epop.at)

### 2012-06-01 Version 4.0.5 ###

* updated-script for data-transfer from previous versions included (thanks to eThink eduacation for the support!)

### 2012-06-01 Version 4.0.4 ###

* corrected draft-file-area-storage-problem2012-05-31 4.0.3.
* implemented ePOP-functionality for smartphone-app

### 2011-12-09 Version 4.0.3 ###

* changed settings.php-problem for Moodle 2.2

### 2011-11-23 Version 4.0.3 ###

* eliminated a few glitches
* new icons

### 2011-11-2 Version 4.0.2 ###

* changes table-names to Moodle 2.0-standard, Module-block is now called exaport
* deleted update.php

### 2011-10-26 Version 4.0.1 ###

* minor changes and bugfixes
* update of view-based scorm export

### 2011-07-13 Version 4.0 ###

* updated to Moodle 2.x-compatibility
* introduction of connection to Exabis Competence Grid
* added a few configure block options

### 2009-03-19 Version 3.2.1 ###

* minor bug-fixes: corrected user-id-problem

### 2009-03-06 Version 3.2.1 changes from 3.2.0 to 3.2.1: ###

* sharing-bug: users not correctly read from moodle
* ie bug: sharing selections didn't work
* import/export of umlaut's in scorm format now working correctly
* categorie delete bug
* view-bug if a user has no portfolio-items

### 2009-01-01 Version 3.2.0 ###

* Error changes for views
* Allow export in epx/scorm of whole ePortfolio or a single view only
* List of shared views instead of shared view-items
* Switching between old ePortfolio (without views) and new ePortfolio layout

### 2008-11-20 Version 3.1.0 ###

* Added views function
* Views can contain different items, headlines, texts and personal informations
* Drag and Drop for views
* Views can be external or internal shared

### 2008-09-21 ###

* ePortfolio block is now in moodle cvs

### 2008-09-01 Version 3.0.0 ###

* Complete Code-Review
* Joined the 3 portfolio-types (external, note, file) into one table
* Some Postgres compatibility changes, because it has no concat_ws function!
* added de_du

Version Version 2.2

* Exabis ePortfolio now requires PHP 5 - if you don't have it don't use the .epx-Export
* Added Export of .epx-Files

### 2008-07-31 Version 2.1.3 ###

* New languages: Greek and Czech
* Corrected bug when viewing external portfolio with guest user

### 2008-03-12 Version 2.1.2 - Greetings from the moodlemoot in Heidelberg/Germany! ###

* Corrected bug at export: Ressource-IDs of the SCORM export were mixed up. Thanks to Panayiotis Papaharalambous for reporting this bug.
* Wrong parameter at Breadcrumb of export.php corrected. Thanks to Panayiotis Papaharalambous again :)

### 2008-03-05 Version 2.1.1 ###

* Corrected small bug at export: When username contained an @, the export didn't work.

### 2008-01-02 Version 2.1 ###

* Major changes due to code review. This version is not compatible with previous versions. We will provide an update script for everyone who wants to update from older versions as soon as possible (during january 2008).
* Directory of whole portfolio-plugin is now blocks/exabis_eportfolio
* Language packs are now in blocks/exabis_eportfolio/lang/
* Language packs were renamed to block_exabis_eportfolio.php
* Block was renamed to exabis_eportfolio
* All the tables start with blocexabepor
* Added foreign table keys and indexes
* Removed backticks in sql statements
* Removed combination of NOTNULL="false" and DEFAULT="0"
* Removed nonstandard code instead of addslashes at import
* Changed directory for files to moodledata/exabis_eportfolio
* Implemented portfoliofile.php, which is a simplified version of file.php and has special protection for portfolio files
* removed non-XHTML compliant code
* removed hardcoded CSS
* removed uninitialized variables
* used PARAM_TEXT for category names
* timemodified reads time() after passing the formular data
* used prefix for functions in lib.php files
* Used fullname()
* Removed hardcoded charset=iso-8859-1 in export.php file
* Eportfolio block allowed on the front page now
* Used CONTEXT_SYSTEM for the capabilities and legacy user. If you want to change the rights from specific users you have to define a global role and unset the specific capability.
* Split up add_file.php into add_file.php and add_file_from_moodleimport.php and checked if the user is allowed to add this file (when importing from an assignment)
* Typos and other minor problems
* localized alt-tags
* Shortened table names
* XSS issues in portfoliofile.php and external links
* Removed possible SQL injection at import
* Corrected typos and coding errors
* Improved general accesssibility
* When using the block on the frontpage the double site link navigation was removed
* Form's definition() doesn't use existing data
* Removed redirects
* Removed the use of $_SERVER['HTTP_REFERER']
* The exabis_eportfolio:import-capability is now not set - the system administrator has to deside whether he wants to allow import or not.
* Block title is now in language-file

### 2007-11-29 Version 2.03 ###

* Changed name of language-file. bookmark.php is now exabisportfolio.php
* Cleaned up the code
* Removed all PARAM_RAW (except in one case where I do a manual check)
* Rewrote SQL for both MySQL and PostgreSQL (use of XMLDB, applied rules for SQL)
* Removed all global variables except the ones defined from Moodle
* Changed directory portfolio/ to eportfolio/
* Added $CFG->dirroot before require_once, require, include, include_once and before links.
* Removed bug: when deleting a categorie the entries weren't deleted.
* Set the Import-Capabilitiy default to off because the import may be a security risk.

### 2007-11-12 Version 2.02 ###

* Removed bug when exporting external portfolios (comment-column was not created when you didn't update the plugin)
* When sharing a portfolio entry your own name is now shown.
* Problem with not finding the mimeinfo()-function (white page when editing a file portfolio entry)
* Added capability system. Comment: The Exabis ePortfolio-rights have to be set globally (Assign global roles). Comment: the capability shareextern needs shareintern. You can only share extern if both shareintern and shareextern are set.
  allowposts is used to prevents posts on other (shared) bookmarks. You can always post on your own bookmark.
* Changed directory structure: put all the code inside eportfolio/. You can delete the direcotries bookmark/ and portfolio_export/ that were needed in previous installations. Please delete them after installing the new version.
* Removed direcory files/ and the file inside (mimetypes.php) because moodle is capable of the function mimetypes(). This file is not needed any more.
* Changes place where the exported SCORM-files (.zip) are saved. Put that back into the course-directories because elsewhere they would not be accessable with file.php.
* Comment: Didn't change place where the files of the bookmark are saved: Advantages:
  * Files are accessible now
  * This version is compatible with previous versions <= 2.01 Disadvantage:
  * When a course is deleted the portfolio-files that were uploaded within this course are also deleted. Unfortunately there is no other way to implement this at the moment. The whole thing is a limitation of moodle that files can only be
    accessed within course-directories (with file.php). I heard of plans to solve this problems in future moodle versions. If anyone knows a better solution please tell me :)
* Changed location of images to eportfolio/pix because there were problems one some installations.

### 2007-08-05 Version 2.01 ###

* Added require_login at the external portfolio. Guest user is allowed to, so if you want that a user who hasn't a login is automatically logged in as guest you have to set $CFG->autologinguests to 1
* Fixed problems with external links (the url was preceded with $CFG->wwwroot)
* Fixed breadcrumbs at import/export
* Added some language strings and removed hardcoded strings.
* Removed bug that the bookmark entries were not shown anymore when the course was deleted.
* Added column for Course name at the moodle-intern import.

### 2007-07-24 Version 2.00 ###

* Added pix\i\desc.gif because in Moodle 1.8 this image is missing.
* Minor changes in nearly all files (e.g. replaces
* with
* )
* UI changes in view* and share* - files
* Partially reprogramming of view* and shar* - files
* Added external access for files
* Changed the managing of internal access
* This plugin needs MySQL >= 4.1
* The Blog was removed. If theres a need to convert the blog entries to notes please contact the developer.
* Added comment-function to all files, external links and notes when the user is viewing them (removed direct linking to files or links)
* changed most of the forms to formslib
* Block should not be shown on the start page of moodle - the paths were incorrect there. You should see the Block only when a course is selected.
* Added import for SCORM-files. At the moment this import can only import previously exported files.
* Updated export. Please use only new exported files for import. Now markers are used in the comment-file to import the content again.
* Added export of comments
* Added functionality to import files from moodle assignments.
* Added many more minor improvements.

### 2007-04-16 Version 1.06 ###

* Corrected wrong header when viewing notes in view_notes.php
* Corrected error on displaying notes in view_note.php
* Deleted all occurences of deprecated function optional_variable()
* Improved breadcrumb when viewing notes.
* Corrected access problems in viewbloglist.php and viewsharedblog.php

### 2007-04-05 Version 1.05 ###

* Added header when editing categories (main category, sub category)
* Allowed file upload when editing a file item in the portfolio
* When you click the button "select all" at sharing items the item is not shared with new user who join the course (would be uncontrollable)
* Corrected showing of portfolio-items. No items of other courses are shown.
* Denied acces when using the "Login As"-Function. The portfolio has to be private!
* Added a column in the portfolio-view where you can see which item is published in which course
* Minor Bugfixes

### 2007-03-28 Version 1.04 ###

* Removed security bug in portfolio_blog/comments.php: Teacher had read access to the e-portfolio of the students which wrote journal-entries.
* Bugfixes in portfolio_blog/viewbloglist.php: Read of Teacher and Student Journals
* Suppressed error message after uploading a file in add_file.php
* Corrected the SQL-query for the export of the personal description

### Version 1.03 ###

* First official release

