<?php
// This file is part of Exabis Eportfolio (extension for Moodle)
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
// (c) 2016 GTN - Global Training Network GmbH <office@gtn-solutions.com>.

$string['translation:language'] = 'English';
$string['translation:person'] = 'Andreas Riepl';
$string['translation:organisation'] = 'GTN GmbH';
$string['translation:email'] = 'ariepl.work@gmail.com';

// === Main ===
// Shown in admin plugin list.
$string['pluginname'] = 'Exabis ePortfolio';
// === Shown in block title and all headers.
$string['blocktitle'] = 'Exabis ePortfolio';
$string['exaport:use'] = 'Use allowed';
$string['exaport:addinstance'] = 'add Exabis ePortfolio to the course';
$string['exaport:myaddinstance'] = 'add Exabis ePortfolio on My home';
$string['exaport:export'] = 'Export of SCORM-Files';
$string['exaport:import'] = 'Import of SCORM-Files';
$string['exaport:importfrommoodle'] = 'Import from Moodle';
$string['exaport:shareintern'] = 'Internal sharing of collections';
$string['exaport:shareextern'] = 'External sharing of collections';
$string['exaport:allowposts'] = 'Allow posting';
$string['exaport:competences'] = 'Allow competences';
$string['exaport:audititemcontent'] = 'Audit Exaport item content';
$string['audititemcontent'] = 'Item-content migration audit';
$string['audititemcontentaction'] = 'Action';
$string['audititemcontentaffecteditems'] = 'Affected items';
$string['audititemcontentcode'] = 'Finding code';
$string['audititemcontentcount'] = 'Count';
$string['audititemcontentcurrentaudit'] = 'Current database and file-reference checks';
$string['audititemcontentdownloadjson'] = 'Run audit and download JSON';
$string['audititemcontentfilters'] = 'Audit scope';
$string['audititemcontentguidance'] = 'Details and guidance';
$string['audititemcontenthistoricalreport'] = 'Historical migration report';
$string['audititemcontentinformation'] = 'Informational counts';
$string['audititemcontentinvalidreport'] = 'The stored migration report could not be decoded.';
$string['audititemcontentitemid'] = 'Item ID';
$string['audititemcontentitemid_help'] = 'Leave empty for a site-wide audit, or enter a positive item ID to restrict attributable checks.';
$string['audititemcontentnofindings'] = 'Database and file-reference checks passed.';
$string['audititemcontentnoreport'] = 'No completed item-content migration report is stored (report identifier 2026101902).';
$string['audititemcontentopen'] = 'Open audit';
$string['audititemcontentorphanlegacyfile'] = 'Legacy files without a parent item exist. A known cause in earlier versions was category deletion that removed items but left their associated files behind. The migration preserves these orphaned files because their parent items no longer exist.';
$string['audititemcontentperformancewarning'] = 'A site-wide audit may take time on a large installation. The audit runs only when you submit this form.';
$string['audititemcontentpositive'] = 'Enter a positive item ID.';
$string['audititemcontentreadonlynotice'] = 'This audit is read-only. It never migrates, repairs, moves, creates, or deletes content.';
$string['audititemcontentrelatedids'] = 'Related record IDs';
$string['audititemcontentreportmeta'] = 'Report identifier {$a->version}, completed {$a->completed}.';
$string['audititemcontentrun'] = 'Run audit';
$string['audititemcontentsamplelimit'] = 'Sample limit';
$string['audititemcontentsamplelimit_help'] = 'Maximum diagnostic IDs shown for each finding, from 1 to 1000.';
$string['audititemcontentsamplerange'] = 'Enter a sample limit from 1 to 1000.';
$string['audititemcontentsamples'] = 'Bounded sample IDs';
$string['audititemcontentseverity'] = 'Severity';
$string['audititemcontentsummary'] = 'Database and file-reference checks: {$a->errors} error findings, {$a->warnings} warning findings.';
$string['audititemcontentvalue'] = 'Value';
$string['audititemcontentverbose'] = 'Show informational and related record IDs';
$string['audititemcontentverbose_help'] = 'Shows additional bounded identifiers and informational counts. Sensitive values remain hidden.';
$string['exaport:viewartifactsfromstudents'] = 'Can see portfolio pages of own students';
$string['new'] = 'New';
$string['addbookmark'] = 'Add bookmark';
$string['addcategory'] = 'Add category';
$string['attachment'] = 'attachment';
$string['attachincluded'] = 'attachment?';
$string['awaiting'] = '($a awaiting)';
$string['back'] = 'Back';
$string['cancel_edit_comment'] = 'cancel comment editing';
$string['close'] = 'close';
$string['backtocourse'] = 'Back to course';
$string['categories'] = 'Categories';
$string['explaincategories'] = 'Categories: here you can create and modify categories';
$string['category'] = 'Category';
$string['categoryhead'] = 'Category name';
$string['categorysaved'] = 'Category added.';
$string['categoryedited'] = 'Category saved.';
$string['categorydeleted'] = 'Category deleted.';
$string['parentcategory'] = 'Parent category';
$string['rootcategory'] = 'Root';
$string['invalidparentcategory'] = 'Please select a valid parent category.';
$string['date'] = 'Date';
$string['dontincludeurl'] = 'Check this box to unassociate the bookmark with the URL';
$string['duplicatedurl'] = 'You already have this URL bookmarked.';
$string['editcategories'] = 'edit categories';
$string['explaining'] = 'The Portfolio can be used to store web addresses, files, and notes, allowing users to jot down insights or brief comments';
$string['explainingmoredata'] = '<strong>This is your space to gather evidence of your learning journey.</strong>
            <ul>
                <li><strong>Add your best work:</strong> Upload files, web links, or descriptions of projects, presentations, and more.</li>
                <li><strong>Reflect on your experiences:</strong> Explain what you learned, the challenges you faced, and your achievements for each piece.</li>
            </ul>
            <strong>Think of each item as a story highlighting your skills and knowledge.</strong>';
$string['explaininglink'] = 'Links.  These links may be shared with all authorized course members.';
$string['explainingfile'] = 'Files. These files may be shared with all authorized course members.';
$string['explainingnote'] = 'Notes. These notes may be shared with all authorized course members.';
$string['explainingshare'] = 'To allow a participant to see the link, click on their name and then click on Save Changes. You can choose more than one participant.';
$string['explainingshared'] = 'These participants have shared some of their external links, files or notes.';
$string['explainingsharefile'] = 'To allow a participant to see the file, click on their name and then click on Save Changes.  You can choose more than one participant.';
$string['explainingsharenote'] = 'To allow a participant to see the note, click on their name and then click on Save Changes.  You can choose more than one participant.';
$string['file'] = 'File';
$string['iconfile'] = 'Thumbnail';
$string['iconfile_help'] = 'Use this field for a preview image.';
$string['firstnameshared'] = 'First Name';
$string['go'] = 'Go!';
$string['hidesummary'] = '(hide summary)';
$string['managecategories'] = 'Manage categories';
$string['mandatoryfields'] = 'The field\'s name, category and intro are required. Please fill them in.';
$string['mandatoryfieldsforcat'] = 'The field name is required. Please fill them in.';
$string['myportfolio'] = 'My Portfolio';
$string['aboutmyportfolio'] = 'About My Portfolio';
$string['myportfoliotitle'] = 'Exabis ePortfolio module: Add your links and files here.';
$string['newlink'] = 'Add new link';
$string['newfile'] = 'Add new file';
$string['newnote'] = 'Add new note';
$string['nocategories'] = '(no categories yet)';
$string['nobookmarksall'] = '(no items yet)';
$string['nobookmarkslink'] = '(no links yet)';
$string['nobookmarksfile'] = '(no files yet)';
$string['nobookmarksnote'] = '(no notes yet)';
$string['noentry'] = 'No entry';
$string['note'] = 'Note';
$string['notetitle'] = 'Note';
$string['shared_views'] = 'Shared Collections';
$string['showall'] = 'Show Other Courses Too';
$string['showcourse'] = 'Show This Course Only';
$string['showsummary'] = '(show summary)';
$string['strshare'] = 'Share';
$string['strunshare'] = 'Unshare';
$string['summary'] = 'Summary (optional)';
$string['url'] = 'URL';
$string['maincategory'] = 'Main category';
$string['subcategory'] = 'Sub category';
$string['accessoptions'] = 'Who has access?';
$string['shareallexceptthose'] = 'Access for <span class=\'block_eportfolio_bold\'>all</span> (even those who aren\'t listed here) except the following users';
$string['sharenoneexceptthose'] = 'Access for <span class=\'block_eportfolio_bold\'>nobody</span> except the following users';
$string['internalaccessall'] = 'Access for <span class=\'block_eportfolio_bold\'>all</span>';
$string['internalaccessusers'] = 'Access only for the following users';
$string['internalaccessgroups'] = 'Access only for the following groups';
$string['externaccess'] = 'external ePortfolio-Link';
$string['emailaccess'] = 'Share by Email';
$string['emailaccessdescription'] = 'Enter one email address per line.<br />Each recipient receives a unique link to this collection. If you remove an address, access through its link is revoked.';
$string['emailaccessmessagesubject'] = 'New shared collection for you';
$string['emailaccessmessage'] = 'Hello! {$a->sendername} has shared the collection "{$a->viewname}" for you. You can view it here: {$a->url}';
$string['emailaccessmessageHTML'] = 'Hello!<br />{$a->sendername} has shared the collection "{$a->viewname}" for you.<br />You can view it <a href="{$a->url}">here</a>.';

// 'emailaccessmessagesubject_updatedview' => [
//     'Ich habe ein Eportfolio aktualisiert, welches ich mit Ihnen geteilt habe',
//     'I updated an eportfolio view I shared with you',
// ],
$string['emailaccessmessagesubject_updatedview'] = '{$a->sendername} made changes to a collection shared with you.';
$string['emailaccessmessage_updatedview'] = 'Hello! {$a->sendername} has updated the collection "{$a->viewname}" they shared with you. You can view it here: {$a->url}';
$string['emailaccessmessageHTML_updatedview'] = 'Hello!<br />{$a->sendername} has updated the collection "{$a->viewname}" they shared with you.<br />You can view it <a href="{$a->url}">here</a>.';
$string['showallusers'] = 'Show users of all my courses';
$string['showcourseusers'] = 'Show only users of the course';
$string['sharedpersons'] = 'Persons with shared Portfolios';
$string['moodleimport'] = 'Import from Moodle-assignments';
$string['nomoodleimportyet'] = 'At the moment you have no submission at any assignment!';
$string['deletecategoryconfirm'] = 'Do you really want to delete the category "{$a->name}"? All entries in this category and all subcategories will be deleted!';
$string['name'] = 'Name';
$string['role'] = 'Role';
$string['nousersfound'] = 'No users found';
$string['delete'] = 'Delete';
$string['add'] = 'Add';
$string['edit'] = 'Edit';
$string['checkall'] = 'Check all';
$string['grouptitle'] = 'Group title';
$string['membercount'] = 'Number of members';
$string['nogroupsfound'] = 'No groups found';
$string['make_it_yours'] = 'Make it yours';

// === Export/import.
$string['import'] = 'Import SCORM-File';
$string['import_short'] = 'Import';
$string['explainexport'] = 'Export your portfolio here.';
$string['createexport'] = 'Create SCORM-File';
$string['createexportxapi'] = 'Create XAPI-File';
$string['clicktodownloadscorm'] = 'Press button to download the SCORM file:';
$string['add_directory_structure'] = 'Add directory-structure';
$string['download'] = 'Download';
$string['endedit'] = 'End editing';
$string['change'] = 'Change';
$string['explainpersonal'] = 'Personal information';
$string['personal'] = 'Information';
$string['descriptionsaved'] = 'description saved';
$string['course'] = 'Course';
$string['importexport'] = 'Import/Export';
$string['explainimport'] = 'Here you can import a SCORM-File into the portfolio. If markers from previous exports are found the import tries to import the data in the existing filestructure.';
$string['makeimport'] = 'Import';
$string['add_this_file'] = 'add this file';
$string['bookmarksall'] = 'All Items';
$string['bookmarkslinks'] = 'Links';
$string['bookmarksfiles'] = 'Files';
$string['bookmarksnotes'] = 'Notes';
$string['noguestpost'] = 'Guests don\'t have access here!';
$string['comments'] = 'Comments';
$string['addcomment'] = 'Add comment';
$string['editcomment'] = 'Edit comment';
$string['savecommentchanges'] = 'Save changes';
$string['externcomment'] = 'Share comments in external portfolio';
$string['itemgrading'] = 'Grading';
$string['gradeitem'] = 'Grade the item';
$string['submititem'] = 'Submit';
$string['saveitem'] = 'Save and close';
$string['saveandkeepediting'] = 'Save and keep editing';
$string['saveitemandnotify'] = 'Save and notify';
$string['contentaftersave'] = 'Save the page, then add files under Content.';
$string['disableditemwriteapi'] = 'This legacy item write service is disabled. Use the structured content interface.';

// === Notes.
$string['deletenoteconfirm'] = 'Do you really want to delete this note?';
$string['deletelinkconfirm'] = 'Do you really want to delete this link?';
$string['deletefileconfirm'] = 'Do you really want to delete this file?';

// === Different.
$string['couldninsertcomment'] = 'Couldn\'t insert comment!';
$string['importedcommentsstart'] = 'Imported comments:<br /><br />';
$string['importedcommentsend'] = 'End of imported comments';
$string['filetypenotdetected'] = 'Filetype of $a->filename ($a->title) could not be detected. File not imported!';
$string['linkedfilenotfound'] = 'File $a->filename in $a->url ($a->title) was not found. File not imported!';
$string['couldntinsert'] = 'Couldn\'t insert $a into database';
$string['couldntcreatedirectory'] = 'Couldn\'t create directory';
$string['couldntcopyfile'] = 'Couldn\'t copy file for $a! File not imported.';
$string['success'] = 'File imported successful';
$string['couldntinsertcategory'] = 'Could not insert category!';
$string['couldntupdatecategory'] = 'Could not update category!';
$string['couldntextractscormfile'] = 'Couldn\'t extract SCORM-file!';
$string['couldntcreatetempdir'] = 'Couldn\'t create temporary directory!';
$string['scormhastobezip'] = 'SCORM-File has to be a .zip-File';
$string['uploadfailed'] = 'Upload failed.';
$string['couldntupdatedesc'] = 'Could not update your description!';
$string['couldntinsertdesc'] = 'Could not insert the description!';
$string['exportcomment'] = 'This is an exported file from Exabis ePortfolio. Please do not remove the comments, they are needed for the import!';
$string['comment'] = 'Comment';
$string['commentshouldnotbeempty'] = 'You have to enter a comment.';
$string['title'] = 'Title';
$string['titlenotemtpy'] = 'You have to enter a title.';
$string['intro'] = 'Content';
$string['shortdescription'] = 'Short description';
$string['project_description'] = 'The why behind this project';
$string['project_process'] = 'Making it happen';
$string['project_result'] = 'Results and learnings';
$string['intronotempty'] = 'You have to enter a content.';
$string['link'] = 'Link';
$string['mixed'] = 'Pages';
$string['add_mixed'] = 'Add new page';
$string['categorynotempty'] = 'You have to choose a category.';
$string['urlnotempty'] = 'You have to enter an URL.';
$string['selectall'] = 'Select All';
$string['deselectall'] = 'Deselect All';
$string['internalaccess'] = 'Internal Access';
$string['externalaccess'] = 'External Access';
$string['loginasmode'] = 'You can\'t access portfolios in \'Login As\'-Mode.';
$string['badsessionkey'] = 'Bad Session Key';
$string['invalidinstance'] = 'That\'s an invalid instance';
$string['invalidcourseid'] = 'That\'s an invalid course id';
$string['wronglinkid'] = 'Wrong link id';
$string['incorrectlinksid'] = 'Incorrect links post id';
$string['incorrectnoteid'] = 'Incorrect note id';
$string['unknownaction'] = 'Unknown action';
$string['filenotfound'] = 'File not found';
$string['wrongfileid'] = 'Wrong file id';
$string['wrongfilepostid'] = 'Wrong file id';
$string['wrongnoteid'] = 'Wrong note id';
$string['wrongnotepostid'] = 'Wrong note postbid';
$string['bookmarknotfound'] = 'Bookmark not found';
$string['commentnotfound'] = 'Comment not found';
$string['updateposterror'] = 'There was an error updating this post in the database';
$string['deleteposterror'] = 'Error occured while deleting post';
$string['addposterror'] = 'There was an error adding this post in the database';
$string['invalidassignmentid'] = 'Invalid assignment id';
$string['invalidfileatthisassignment'] = 'File does not exist at this assignment!';
$string['publishedportfolios'] = 'Published Collections';
$string['viewcategories'] = 'manage categories';
$string['updownarrow'] = 'updown arrow';
$string['comment_delete_confirmation'] = 'Do you really want to delete this comment?';

// Shared portfolios.
$string['nocoursetogether'] = 'No Course';
$string['nothingshared'] = 'Nobody is sharing a portfolio with you';
$string['nothingsharedwithme'] = 'Nothing is shared with you';
$string['nothingsharedbyme'] = 'You haven\'t shared anything';

// === Errors.
$string['nouserforid'] = 'User not found (id unknown)';
$string['nouserforaccess'] = 'User not found (access-code unknown)';

// === Export.
$string['export'] = 'Export SCORM-File';
$string['export_short'] = 'Export';
$string['exportepx'] = 'Export EPX-File';
$string['createepxexport'] = 'Create EPX-File';
$string['exportviewselect'] = 'To export all items of a specific collection, please select it here';
$string['export_directory'] = 'Export Directory-structure';
$string['createexport_directory'] = 'Create Directory-structure';

// === Stuff.
$string['type'] = 'Type';
$string['share'] = 'Share';
$string['explainingall'] = 'All Items in your portfolio';
$string['share_to_other_users'] = 'Search Users';
$string['other_users_course'] = 'Users not in my courses';
$string['other_groups_course'] = 'Other courses';

// === Item sorting.
$string['userdefinedsort'] = 'Define your own search';
$string['movetop'] = 'Move top';
$string['movebottom'] = 'Move bottom';

// === Views.
$string['view'] = 'Collection';
$string['views'] = 'My Collections';
$string['explainingviews'] = 'Manage your collections.';
$string['noviews'] = 'Please create a new Collection';
$string['viewnotfound'] = 'Collection not found';
$string['newview'] = 'Add Collection';
$string['viewinformation'] = 'Collection Information';
$string['viewdescription'] = 'description';
$string['viewdesign'] = 'Collection Design';
$string['viewitems'] = 'Your Pages';
$string['viewitem'] = 'Page';
$string['view_specialitems'] = 'Special Pages';
$string['view_specialitem_headline'] = 'Headline';
$string['view_specialitem_personal'] = 'Personal information';
$string['view_specialitem_text'] = 'Text';
$string['view_specialitem_text_help'] = 'The block with custom text. You can format the text as you need';
$string['view_specialitem_media'] = 'Media';
$string['view_specialitem_badge'] = 'Badge';
$string['view_specialitem_headline_defaulttext'] = 'Enter Headline Here';
$string['view_specialitem_text_defaulttext'] = 'Enter Text Here';
$string['view_sharing'] = 'Sharing';
$string['viewand'] = 'and';
$string['view_sharing_noaccess'] = 'No Access';
$string['show'] = 'Show';
$string['thiscourse'] = 'This course';
$string['othercourses'] = 'other courses';
$string['autofillview'] = 'Automatically add all available pages to this collection';
$string['sharetoteacher'] = 'Share to all teachers in this course';
$string['createpage'] = 'Drag and drop content blocks from the tabs below to create your collection.';
$string['chooselayout'] = 'Select how you would like the columns in your collection to be laid out.';
$string['viewtitle'] = 'Title and description';
$string['viewcontent'] = 'Content';
$string['viewlayout'] = 'Layout';
$string['edit_view_template'] = 'Edit template';
$string['save_view_template'] = 'Save template';
$string['apply_view_template_block'] = 'Apply block';
$string['view_template_content_instructions'] = 'Create the starting content with headings and formatted text. Apply block changes, then save the template.';
$string['view_template_files_unsupported'] = 'Uploaded images and files are not supported in templates yet.';
$string['viewshare'] = 'Share';
$string['viewlayoutgroup1'] = '1 column';
$string['viewlayoutgroup2'] = '2 columns';
$string['viewlayoutgroup3'] = '3 columns';
$string['viewlayoutgroup4'] = '4 columns';
$string['viewlayoutgroup5'] = '5 columns';
$string['viewlayout1'] = 'Equal widths';
$string['viewlayout2'] = 'Equal widths';
$string['viewlayout3'] = 'Larger left column';
$string['viewlayout4'] = 'Larger right column';
$string['viewlayout5'] = 'Equal widths';
$string['viewlayout6'] = 'Larger centre column';
$string['viewlayout7'] = 'Much larger centre column';
$string['viewlayout8'] = 'Equal widths';
$string['viewlayout9'] = 'Larger centre columns';
$string['viewlayout10'] = 'Equal widths';
$string['personalinformation'] = 'Personal Information';
$string['personalinformation_help'] = 'The block with your personal data, like: name, email.<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your profile</a>';
$string['cvinformation'] = 'CV Information';
$string['cvinformation_help'] = 'The block with your exabis ePortfolio CV data, like: education, employment, e.t.c.<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your CV</a>';
$string['cvgroup'] = 'CV';
$string['headertext'] = 'Headertext';
$string['headertext_help'] = 'The simple block for adding only header line';
$string['item'] = 'Page';
$string['items'] = 'My Pages';
$string['items_help'] = 'The block with your pages<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your pages</a>';
$string['media'] = 'Media';
$string['media_help'] = 'The block with embeded media data, from source like: Youtube, Vimeo, SlideShare, e.t.c.';
$string['fieldstoshow'] = 'Fields to show';
$string['listofartefacts'] = 'List of Pages';
$string['listofbadges'] = 'List of Badges';
$string['addButton'] = 'Add';
$string['saveButton'] = 'Save';
$string['saveViewShareSettingsButton'] = 'Share collection';
$string['saveViewButton'] = 'Save collection';
$string['saveAndNotifyButton'] = 'Save collection and send notifications';
$string['cancelButton'] = 'Cancel';
$string['blocktitle2'] = 'Block title';
$string['blockcontent'] = 'Block content';
$string['firstname'] = 'First name';
$string['lastname'] = 'Last name';
$string['profilepicture'] = 'Profile picture';
$string['nopicture'] = 'no picture';
$string['noprofilepicture'] = 'no profile picture available';
$string['mailadress'] = 'Email adress';
$string['nomail'] = 'no email';
$string['noemails'] = 'no email adress available';
$string['aboutme'] = 'About me';
$string['aboutme_description'] = 'Predefined by CV information, but can be editabled for every block';
$string['notify'] = 'notify';
$string['sharejs'] = 'share';
$string['mediacontent'] = 'URL or embed code *';
$string['height'] = 'Height';
$string['width'] = 'Width';
$string['media_allowed_notes'] = 'URLs from the following sites are allowed:';
$string['filterByTag'] = 'Filter by tag';
$string['tagarea_block_exaportitem'] = 'My Pages';
$string['searchByTitle'] = 'Search';
$string['clearAllFilers'] = 'Clear all filters';
$string['clear_category_filter'] = 'Clear category filter';
$string['filter_no_category'] = 'No category';
$string['show_items_from_subcategories'] = 'Show items from subcategories';
$string['show_items_from_other_users'] = 'Show items from other users in your shared categories';
$string['page_owner'] = 'Page owner: {$a}';
$string['show_items_from_other_users_help'] = 'Tick <strong>“Show items from other users in your shared categories”</strong> to see items that other people added to your shared categories, such as documents from your trainer. When the box is unticked, My Portfolio shows only your own items. Your choice is saved.';
$string['sharedcategoryitemstour_name'] = 'Exaport: My Portfolio';
$string['sharedcategoryitemstour_description'] = 'Explains how to show items added by others and what you can create in My Portfolio.';
$string['sharedcategoryitemstour_title'] = 'Items added by others';
$string['portfolio_create_tour_open_menu'] = 'Click <strong>“{$a}”</strong> to see what you can create.';
$string['portfolio_create_tour_options'] = 'What you can create';
$string['portfolio_create_tour_page'] = 'Start a blank Page for text, links and files.';
$string['portfolio_create_tour_upload'] = 'Start a Page with the uploaded file attached and its filename as the editable Page title.';
$string['portfolio_create_tour_category'] = 'Group related Pages and Collections in your Portfolio.';
$string['portfolio_create_tour_collection'] = 'Put several Pages together into a presentation you can share.';
$string['layout_mode_folder'] = 'Hierarchical';
$string['layout_mode_flat'] = 'Flat';
$string['searchcategory'] = 'Search Category...';
$string['edit_category'] = 'Edit category';
$string['add_view_entry'] = 'Collection';
$string['filter_entry_type'] = 'Show';
$string['filter_entry_type_all'] = 'All (pages & collections)';
$string['filter_entry_type_items'] = 'Pages only';
$string['filter_entry_type_views'] = 'Collections only';
$string['share_filter_all_types'] = 'All types';
$string['share_filter_collections'] = 'Collections';
$string['share_filter_updated'] = 'Last updated';
$string['share_filter_no_matches'] = 'No matching results';
$string['share_filter_search_titles'] = 'Search titles';
$string['share_filter_shared_by'] = 'Shared by';
$string['share_filter_search_user'] = 'Search User...';
$string['share_filter_clear_users'] = 'Clear user filter';
$string['share_filter_group_by_sender'] = 'Group by sender';
$string['share_filter_category_course'] = 'Show course first';
$string['share_filter_collection_course'] = 'Show senders from this course first';
$string['share_filter_no_course_priority'] = 'No course priority';
$string['share_course_unspecified'] = 'No course specified';
$string['sharedwith'] = 'Shared with';
$string['sharedwithotherusers'] = 'Shared internally with other users';
$string['sharedwith_user_cnt'] = 'Shared with {$a} users';
$string['sharedwith_onlyme'] = 'Shared only with me';
$string['sharedwith_shareall'] = 'Shared with all users';
$string['sharedwith_shareexternal'] = 'External link';
$string['sharedexternalcategory'] = 'Shared externally';
$string['sharedwith_group'] = 'Shared with selected groups';
$string['sharedwith_group_cnt'] = 'Shared with {$a} groups';
$string['share_tooltip_users'] = 'Shared internally with the following users: {$a}';
$string['share_tooltip_groups'] = 'Shared internally with the following groups: {$a}';
$string['share_tooltip_all'] = 'Shared internally with all users.';
$string['share_tooltip_external'] = 'Shared externally via URL.';
$string['share_tooltip_emails'] = 'Shared through individual email links.';
$string['share_summary_none'] = 'Not shared';
$string['share_summary_all'] = 'Internal: all users';
$string['share_summary_groups'] = 'Internal: selected groups';
$string['share_summary_users'] = 'Internal: selected users';
$string['share_summary_external'] = 'External link';
$string['share_summary_emails'] = 'Email recipients';

// === Copy to course.
$string['filecopiedtocourse'] = 'File copied to course $a->coursename under the name of $a->filename';
$string['copyitemtocourse'] = 'Copy to course';
$string['desp_language'] = 'Desp Language';
$string['cofigureblock'] = 'Configure Block';
$string['selectitems'] = 'Select items';
$string['configureblock_text'] = 'Choose text';
$string['configureblock_headline'] = 'Choose headline';
$string['configureblock_item'] = 'Choose pages';
$string['configureblock_media'] = 'Choose media';
$string['configureblock_personal_information'] = 'Choose personal info';
$string['configureblock_cv_information'] = 'Choose cv info';
$string['configureblock_badge'] = 'Choose Badges';
$string['cofigureblock_cvinfo_education_history'] = 'Education history';
$string['cofigureblock_cvinfo_employment_history'] = 'Employment history';
$string['cofigureblock_cvinfo_certif'] = 'Certifications, accreditations and awards';
$string['cofigureblock_cvinfo_public'] = 'Books and publications';
$string['cofigureblock_cvinfo_mbrship'] = 'Memberships';
$string['cofigureblock_cvinfo_goals'] = 'My goals';
$string['cofigureblock_cvinfo_skills'] = 'My skills';
$string['cofigureblock_cvinfo_interests'] = 'Interests';
$string['in'] = 'at';
$string['cofigureblock_cvinfo_withfiles'] = 'With attached files';
$string['configureblock_cvinfo_group_by_category'] = 'Display CV elements in categories';

// === Desp.
$string['back_to_desp'] = 'back to language portfolio';
$string['desp_pluginname'] = 'Dossier';
$string['steckbrief'] = 'Profile';
$string['desp_categories'] = '
    stories, roleplays, essays, collagen
    curriculum vitae
    reviews of theatre productions, exhibitions
    project reports and reflections
    audio- and videoclips
    encounters with other nationalities
    thoughts about your language skills
    report cards
    certificates
    acknowledgements
    listening
     - individual work
     - partner work
     - group work
    reading
     - individual work
     - partner work
     - group work
    participating in conversations
     - individual work
     - partner work
     - group work
    speaking fluently
     - individual work
     - partner work
     - group work
    writing
     - individual work
     - partner work
     - group work
';

// === Config.
$string['config_feature_copy_to_course'] = 'Allow students to copy ePortfolio files to their courses';
$string['competenceinteraction'] = 'Allow interaction with block Exabis Competence Grid, in case it is installed';
$string['opencomps'] = 'Choose your competences';
$string['selectcomps'] = 'Choose competences associated with your upload!';
$string['competences_old_version'] = 'An outdated version of Exabis Competences that is no longer supported by Exabis Eportfolio is installed on this moodle.';
$string['expandcomps'] = 'Expand all';
$string['contactcomps'] = 'Contract all';
$string['studentcomps'] = 'Here you can self-assess whether you have acquired the competency with your page.';
$string['teachercomps'] = 'Here you can assess whether your students have acquired the competency with this page.';
$string['competences'] = 'competences';
$string['desp_einleitung'] = 'Here is your portfolio. You can show others what you have accomplished by yourself.';
$string['settings_interaktion_exacomp_head'] = 'Interaction exabis ePortfolio - Exabis Competence Grid';
$string['settings_interaktion_exacomp_body'] = 'Interaction with block Exabis Competence Grid, in case it is installed';
$string['settings_allow_loginas_head'] = 'Allow "login as"';
$string['settings_allow_loginas_head_alternative'] = 'Allow "login as"';
$string['settings_allow_loginas_body'] = '';
$string['settings_create_desp_categories_head'] = 'Create Desp Categories';
$string['settings_create_desp_categories_body'] = '';
$string['settings_disable_shareall_head'] = 'Disable sharing with all users';
$string['settings_disable_shareall_body'] = 'Hide the "Everyone with an account" audience for categories, items and collections and deactivate access through that audience. Existing everyone shares are kept and become active again when sharing with everyone is re-enabled, unless their audience has been changed or removed. Saving a sharing form while sharing with everyone is disabled may change its audience. <a href="{$a}">Click here to remove existing "everyone shares".</a>';
$string['settings_disable_externaccess_head'] = 'Disable external access';
$string['settings_disable_externaccess_body'] = 'Disable public sharing links for categories and collections, including access to the items they contain. Existing links are kept but stop working. The same links work again when external access is re-enabled, provided external sharing is still enabled for that content. Saving its sharing settings while external access is disabled can turn off its external sharing.';
$string['settings_disable_shareemails_head'] = 'Disable sharing collections by email';
$string['settings_disable_shareemails_body'] = 'Disable individual email sharing links for collections.';
$string['settings_disable_external_comments_head'] = 'Hide comments in externally shared content';
$string['settings_disable_external_comments_body'] = 'Hide comments when categories or collections and their items are accessed through public sharing links.';
// 'block_exaport_app_externaleportfolio_head' => [
//     'Dateien in Mahara speichern',
//     'Save files to mahara if checked, save to exaport if not checked',
// ],
// 'block_exaport_app_externaleportfolio_body' => [
//     'App: Setze das Häkchen um Dateien in Mahara zu speichern, ansonsten werden Datein im exabis ePortfolio hinterlegt.',
//     'For App',
// ],
$string['block_exaport_maxbytes'] = 'Maximum uploaded file size in Exabis ePortfolio';
$string['block_exaport_maxbytes_body'] = 'This specifies a maximum size that uploaded files can be throughout the Exabis ePortfolio.<br> Value for whole site is: {$a->sitemaxbytes}. See <a href="{$a->settingsurl}">settings</a>';
$string['block_exaport_userquota'] = 'User quota for Exabis ePortfolio';
$string['block_exaport_userquota_body'] = 'The maximum number of bytes that a user can store in their own Exabis ePortfolio.<br> Value for whole site is: {$a->bytes}. See <a href="{$a->settingsurl}">settings</a>';
$string['block_exaport_multiplefilesinitem'] = 'Multiple files in "File" page';
$string['block_exaport_multiplefilesinitem_body'] = 'limit: 10 files';
$string['block_exaport_copytomyportfolio'] = 'Enable "Copy to my portfolio"';
$string['block_exaport_copytomyportfolio_body'] = 'User will be able to copy pages from a shared category into their own collection';
$string['block_exaport_app_alloweditdelete_head'] = 'Students are allowed to edit and delete items after teacher reviews';
$string['block_exaport_app_alloweditdelete_head_alternative'] = 'Students are allowed to edit and delete items after teacher reviews';
$string['block_exaport_app_alloweditdelete_body'] = 'Only useful in combination with Exabis Competence Grid and dakora';
$string['delete_all_shareall'] = 'Remove all existing "Everyone with an account" shares from items, categories and collections? They will not be restored when sharing with everyone is re-enabled. Other sharing methods remain unchanged.';
$string['block_exaport_teachercanseeartifactsofstudents_head'] = 'Teacher can see ALL pages of own students';
$string['block_exaport_teachercanseeartifactsofstudents_head_alternative'] = 'Teacher can see ALL pages of own students';
$string['block_exaport_teachercanseeartifactsofstudents_body'] = 'Trusted teachers have to be configured in their individual profiles and this will only work, if the option above has been activated.<br />{$a}The list of students for each trusted teacher are generated according to their course enrollments.<br />Students cannot disable this access. Access to other users can be given as before.';
$string['block_exaport_teachercanseeartifactsofstudents_configurationlink'] = 'Add required user profile field';
$string['block_exaport_confirm_profilefield_create'] = 'Do you really want to add the required profile field?';
$string['block_exaport_confirm_profilefield_exists'] = 'Profile field for trusted teacher already exists';
$string['block_exaport_profilefield_created'] = 'Profile field for trusted teacher was added';

// === Resume.
$string['resume_template_newresume'] = '<h2>My new CV</h2>';
$string['resume_my'] = 'My CV';
$string['resume_cover'] = 'About me';
$string['resume_coversaved'] = 'Cover saved';
$string['resume_eduhistory'] = 'Education history';
$string['resume_edu'] = 'Education';
$string['resume_edusaved'] = 'Education saved';
$string['resume_deleteeduconfirm'] = 'Do you really want to delete this education?';
$string['resume_edudeleted'] = 'Education deleted';
$string['resume_employhistory'] = 'Employment history';
$string['resume_employ'] = 'Employment';
$string['resume_employsaved'] = 'Employment saved';
$string['resume_deleteemployconfirm'] = 'Do you really want to delete this employment?';
$string['resume_employdeleted'] = 'Employment deleted';
$string['resume_interests'] = 'Interests';
$string['resume_interestssaved'] = 'Interests saved';
$string['resume_startdate'] = 'Start date';
$string['resume_enddate'] = 'End date';
$string['resume_institution'] = 'Institution ';
$string['resume_institutionaddress'] = 'Institution address';
$string['resume_qualification'] = 'Qualification';
$string['resume_qualtype'] = 'Qualification type';
$string['resume_qualname'] = 'Qualification name';
$string['resume_qualdescription'] = 'Qualification description';
$string['resume_files'] = 'Attachments';
$string['resume_employer'] = 'Employer';
$string['resume_employeraddress'] = 'Employer address';
$string['resume_jobtitle'] = 'Job title';
$string['resume_position'] = 'Position';
$string['resume_positiondescription'] = 'Position description';
$string['resume_certif'] = 'Certifications, accreditations and awards';
$string['resume_date'] = 'Date';
$string['resume_title'] = 'Title';
$string['resume_description'] = 'description';
$string['resume_certifsaved'] = 'Certification, accreditation or award saved';
$string['resume_deletecertifconfirm'] = 'Do you really want to delete this certification, accreditation or award?';
$string['resume_certifdeleted'] = 'Certification, accreditation or award deleted';
$string['resume_public'] = 'Books and publications';
$string['resume_contribution'] = 'Contribution';
$string['resume_contributiondetails'] = 'Details of your contribution';
$string['resume_url'] = 'URL';
$string['resume_publicsaved'] = 'Books and publications saved';
$string['resume_deletepublicconfirm'] = 'Do you really want to delete this book or publication?';
$string['resume_publicdeleted'] = 'Book or publication deleted';
$string['resume_mbrship'] = 'Memberships';
$string['resume_mbrshipsaved'] = 'Membership saved';
$string['resume_deletembrshipconfirm'] = 'Do you really want to delete this membership?';
$string['resume_mbrshipdeleted'] = 'Membership deleted';
$string['resume_linkedin'] = 'LinkedIn profile';
$string['resume_linkedinsaved'] = 'LinkedIn profile saved';
$string['resume_deletelinkedinconfirm'] = 'Do you really want to delete this membership?';
$string['resume_linkedindeleted'] = 'LinkedIN profile deleted';
$string['resume_mygoals'] = 'My goals';
$string['resume_goals'] = 'Goals';
$string['resume_goalspersonal'] = 'Personal goals';
$string['resume_goalsacademic'] = 'Academic goals';
$string['resume_goalscareers'] = 'Career goals';
$string['resume_goalspersonalsaved'] = 'Personal goals saved';
$string['resume_goalsacademicsaved'] = 'Academic goals saved';
$string['resume_goalscareerssaved'] = 'Careers goals saved';
$string['resume_myskills'] = 'My skills';
$string['resume_skills'] = 'Skills';
$string['resume_skillspersonal'] = 'Personal skills';
$string['resume_skillsacademic'] = 'Academic skills';
$string['resume_skillscareers'] = 'Career skills';
$string['resume_skillspersonalsaved'] = 'Personal skills saved';
$string['resume_skillsacademicsaved'] = 'Academic skills saved';
$string['resume_skillscareerssaved'] = 'Careers skills saved';
$string['resume_goalscomp'] = 'Educational standards';
$string['resume_skillscomp'] = 'Educational standards';
$string['resume_badges'] = 'Badges';
$string['resume_exportto_europass'] = 'Export to Europass';
$string['resume_exportto_europass_intro'] = '<p>The Europass profile can help people to plan their learning and career development. The profile can be used by organisations – employers, volunteer organisations, recruiters, guidance practitioners, youth organisations, education and training institutions and more – as part of the support and services they offer to people.</p>
        <p>We provide a way for using your CV from Exabis eProtfolio in Europass profile<br>
            The generated XML-file has to be inserted into the page <a href="https://europa.eu/europass/eportfolio/screen/cv-editor?lang=en" target="_blank">Create your CV</a><br>
            (better to be logged in in the Europass previously)<br>
            Press the button "Import Europass CV" and upload XML-file wich will genareted the button below
        </p>

    Some notes:<br>
    <ul>
        <li>You definitely need to check out the resulting CV</li>
        <li>Your personal data will be taken from your Moodle account</li>
        <li>Please check all dates, telephones, addresses</li>
        <li>Images from the HTML-editors will not be exported</li>
        <li>Most texts from the HTML-editors need to be reformatted</li>
        <li>Attached files are not implemented in new version of Europass, so they will not be imported</li>
    </ul>';
$string['resume_exportto_europass_getXML'] = 'Download XML';
$string['resume_expand'] = 'Expand all';
$string['resume_collaps'] = 'Collaps all';

// === Structure sharing.
$string['shared_categories'] = 'Shared Categories';
$string['shared_categories_of'] = 'Shared categories of {$a}';
$string['nothingstructureshared'] = 'Nobody is sharing a structure with you';
$string['browsecategory'] = 'Browse this category';
$string['copycategory'] = 'Copy to my Portfolio';
$string['sharedArtefacts'] = 'Pages shared with you via categories';
$string['shareditems_category'] = 'Group portfolios shared with you';
$string['create_as_note'] = 'Create as Page';
$string['category_not_found'] = 'Category not found';
$string['root_category'] = 'Root Category';
$string['current_category'] = 'Current Category';
$string['change_layout'] = 'Change Layout';
$string['details'] = 'Details';
$string['tiles'] = 'Tiles';
$string['category_up'] = 'back to Parent Category';
$string['supported'] = 'supported by';
$string['developed'] = 'developed by';
$string['myfilearea'] = 'My file area';
$string['show_mystudents'] = 'My students';
$string['show_sharedbyuser'] = 'Shared by users';
$string['enrolled_courses'] = 'Related with courses';
$string['browseportfolio'] = 'Browse this portfolio';

// === Language categories.
$string['lang_categories'] = '';

// === Message.
$string['messageprovider:sharing'] = 'Sharing notifications';
$string['messageprovider:viewupdated'] = 'Updated collection notifications';
$string['messageprovider:categoryupdated'] = 'Updated category notifications';

// === Not Used Anymore.
// 'i_shared' => [
//     'Ich habe ein Eportfolio mit Ihnen geteilt',
//     'I shared an eportfolio view with you',
// ],
$string['i_shared'] = '{$a->sendername} shared the collection {$a->title} with you';
$string['i_updated'] = '{$a->sendername} made changes to the collection {$a->title} shared with you.';
$string['i_updated_category'] = '{$a->sendername} made changes to the shared category "{$a->title}"';
$string['i_updated_page'] = '{$a->sendername} updated the Page "{$a->title}" shared with you.';
$string['page_notification_category'] = '{$a->sendername} saved the Page "{$a->page}" in the shared Category "{$a->category}".';
$string['page_notification_direct'] = '{$a->sendername} saved the Page "{$a->page}", which is shared with you.';
$string['page_notification_open'] = 'Open Page';
$string['page_notification_no_recipients'] = 'The Page was saved. There were no eligible recipients to notify.';
$string['page_notification_send_failed'] = 'The Page was saved. Some notifications could not be sent.';
$string['addstdcat'] = 'import standard categories';
$string['incompatible_video'] = 'To view this video please use the direct link: {$a->link}';
$string['download_pdf'] = 'Download as Pdf';
$string['pdf_settings'] = 'Pdf settings';
$string['pdf_settings_description'] = 'If you use some special or uncommon language characters the generated pdf can have problems. So, you can try to use different font settings<br>
            Your PDF settings will be saved for this collection.<br>So, if your collection is shared with other users - they will see the pdf with your settings.<br>
            Non-standard fonts can have some lost options like bold, italic, e.t.c.';
$string['pdf_settings_fontfamily'] = 'Font family';
$string['pdf_settings_fontsize'] = 'Basic font size';
$string['pdf_settings_showmetadata'] = 'Add collection meta data';
$string['pdf_settings_showusername'] = 'user name';
$string['pdf_settings_showuserpicture'] = 'user picture';
$string['pdf_settings_showuseremail'] = 'user email';
$string['pdf_settings_showuserphone'] = 'user phone';
$string['pdf_customfont'] = 'Upload custom font';
$string['pdf_settings_uploadfont'] = 'Upload self font';
$string['pdf_settings_pagesize'] = 'Page size';
$string['pdf_settings_pageorient'] = 'Page orientation';
$string['pdf_settings_pageorient.portrait'] = 'Portrait';
$string['pdf_settings_pageorient.landscape'] = 'Landscape';
$string['pdf_customfont_help'] = 'Your can upload own .ttf file. We will try to use it for PDF generation.';
$string['pdf_settings_fontfamily_fixedgroup'] = 'Predefined fonts';
$string['pdf_settings_fontfamily_customgroup'] = 'Custom uploaded fonts';
$string['settings_layout_settings_heading'] = 'Layout settings';
$string['block_exaport_allowcustomlayout_head'] = 'Custom options for the collection layout for collection owners';
$string['block_exaport_allowcustomlayout_body'] = 'Allows to use custom collection layout settings (similar to options below) for regular owners of the collection';
$string['settings_layout_settings_description'] = 'Here you can change some collection layout options or use own custom CSS rules to have the collection as you want<br>These settings will be used as default settings <strong>for all collections</strong>';
$string['layout_settings'] = 'Layout settings';
$string['layout_settings_description'] = 'Here you can change some collection layout options or use own custom CSS rules to have the collection as you want';
$string['layout_settings_font_size'] = 'Font size';
$string['layout_settings_border_width'] = 'Border width';
$string['layout_settings_font_weight'] = 'Bold';
$string['layout_settings_border_width_only_bottom'] = 'Only bottom border';
$string['layout_settings_view_headers'] = 'Headers of collection blocks';
$string['layout_settings_view_content'] = 'Content of collection blocks';
$string['layout_settings_custom_css'] = 'Custom CSS';
$string['layout_settings_custom_css_description'] = 'You can use own custom CSS rules here';
$string['selected_competencies'] = 'Achieved Competency';
$string['forms.item.title'] = 'Title';
$string['forms.item.title_help'] = '';
$string['forms.item.project_description'] = 'The why behind this project';
$string['forms.item.project_description_help'] = '<strong>Briefly explain the purpose of your work:</strong><ul>
                <li>What problem did it address?</li>
                <li>What skills did you aim to develop?</li>
                <li>What was the context?</li>
            </ul>';
$string['forms.item.project_description_editor'] = 'The why behind this project';
$string['forms.item.project_description_editor_help'] = '<strong>Briefly explain the purpose of your work:</strong>
            <ul>
                <li>What problem did it address?</li>
                <li>What skills did you aim to develop?</li>
                <li>What was the context?</li>
            </ul>';
$string['forms.item.project_process'] = 'Making it happen';
$string['forms.item.project_process_help'] = '<strong>Describe your journey:</strong>
            <ul>
                <li>What steps did you take to complete this project?</li>
                <li>What challenges did you encounter, and how did you overcome them?</li>
                <li>What resources did you use?</li>
            </ul>';
$string['forms.item.project_process_editor'] = 'Making it happen';
$string['forms.item.project_process_editor_help'] = '<strong>Describe your journey:</strong>
            <ul>
                <li>What steps did you take to complete this project?</li>
                <li>What challenges did you encounter, and how did you overcome them?</li>
                <li>What resources did you use?</li>
            </ul>';
$string['forms.item.project_result'] = 'Results and learnings';
$string['forms.item.project_result_help'] = '<strong>Briefly summarize the outcomes of your project:</strong>
                <ul>
                    <li>What did you achieve?</li>
                    <li>What skills and competencies did you develop or strengthen through this work?</li>
                    <li>What did you learn about yourself and your abilities?</li>
                    <li>What would you do differently next time?”</li>
                </ul>';
$string['forms.item.project_result_editor'] = 'Results and learnings';
$string['forms.item.project_result_editor_help'] = '<strong>Briefly summarize the outcomes of your project:</strong>
                <ul>
                    <li>What did you achieve?</li>
                    <li>What skills and competencies did you develop or strengthen through this work?</li>
                    <li>What did you learn about yourself and your abilities?</li>
                    <li>What would you do differently next time?”</li>
                </ul>';
$string['item.project_information'] = 'Project Information';
$string['view_saved'] = 'Collection saved';
$string['view_sharing_updated'] = 'Collection sharing updated';
$string['list'] = 'List';
$string['what_is_embed_code_title'] = 'What is embed code?';
$string['what_is_embed_code_content'] = '<p>Embed code is code that is generated by a third-party website such as YouTube or Twitter, that a user can copy and paste into his or her own webpage.  This embedded code will then show the same media, application, or feed on the user\'s web page as it does in the original source.</p>
            <p>We provide instructions for the most popular video vendors such as YouTube or Vimeo.</p>
            <p><strong>Finding the embed code on YouTube:</strong></p>
            <ol>
                <li>Go to YouTube</a>.</li>
                <li>Navigate to the video you wish to embed.</li>
                <li>Click the <strong>Share link</strong> below the video, then click the <strong>Embed link</strong>.</li>
                <li>Press <strong>Copy</strong> button in the footer of opened window.</li>
                <li>The embed link will be highlighted in blue and copied to the clipboard.</li>
                <li>Past the code to exabis E-portfolio textarea field.</li>
            </ol>
            <p><strong>Finding the embed code on Vimeo:</strong></p>
            <ol>
                <li>Go to Vimeo.</li>
                <li>Navigate to the video you wish to embed.</li>
                <li>Click the <strong>Share</strong> button, in the top right corner of your video.</li>
                <li>A pop-up will appear with the embed link information. You will need to copy only the <strong>&lt;<i>iframe</i>&gt;</strong> portion of the embed link.
                    Example:<br>
                    <ol>
                        <li>
                            Entire embed link shows the following:<br>
                            <textarea disabled=\'true\' style=\'border: none;background-color:white;width:100%;font-size:0.75em;\'>&lt;iframe src=&quot;https://player.vimeo.com/video/1233456789&quot; width=&quot;640&quot; height=&quot;360&quot; frameborder=&quot;0&quot; allow=&quot;autoplay; fullscreen&quot; allowfullscreen&gt;&lt;/iframe&gt;&lt;p&gt;&lt;a href=&quot;https://vimeo.com/1233456789&quot;&gt;1- Automation Opening[2]&lt;/a&gt; from &lt;a href=&quot;https://vimeo.com/user98765432&quot;&gt;R1 Marketing&lt;/a&gt; on &lt;a href=&quot;https://vimeo.com&quot;&gt;Vimeo&lt;/a&gt;.&lt;/p&gt;</textarea>
                        </li>
                        <li>
                            You only need to copy the <strong>&lt;<i>iframe</i>&gt;</strong> portion:<br>
                            <textarea disabled=\'true\' style=\'border: none;background-color:white;width:100%;font-size:0.75em;\'>&lt;iframe src=&quot;https://player.vimeo.com/video/1233456789&quot; width=&quot;640&quot; height=&quot;360&quot; frameborder=&quot;0&quot; allow=&quot;autoplay; fullscreen&quot; allowfullscreen&gt;&lt;/iframe&gt;</textarea>
                        </li>
                    </ol>
                <li>Past this code to exabis E-portfolio textarea field.</li>
            </ol>
            ';

// === Privacy wordings
$string['privacy:metadata:block_exaportuser'] = 'user\'s data from exabis e-portfolio';
$string['privacy:metadata:block_exaportuser:user_id'] = 'user id';
$string['privacy:metadata:block_exaportuser:description'] = 'description';
$string['privacy:metadata:block_exaportuser:view_items_layout'] = 'user id';
$string['privacy:metadata:block_exaportcate'] = 'user\'s categories';
$string['privacy:metadata:block_exaportcate:pid'] = 'parent category id';
$string['privacy:metadata:block_exaportcate:userid'] = 'user id';
$string['privacy:metadata:block_exaportcate:name'] = 'title';
$string['privacy:metadata:block_exaportcate:timemodified'] = 'last modified';
$string['privacy:metadata:block_exaportcate:courseid'] = 'course id';
$string['privacy:metadata:block_exaportcate:description'] = 'description';
$string['privacy:metadata:block_exaportcate:subjid'] = 'related subject id';
$string['privacy:metadata:block_exaportcate:topicid'] = 'related topic id';
$string['privacy:metadata:block_exaportcate:source'] = 'source';
$string['privacy:metadata:block_exaportcate:sourceid'] = 'source id';
$string['privacy:metadata:block_exaportcate:parent_ids'] = 'list of parent ids';
$string['privacy:metadata:block_exaportcate:parent_titles'] = 'list of parent titles';
$string['privacy:metadata:block_exaportcate:stid'] = 'schooltype id';
$string['privacy:metadata:block_exaportcate:sourcemod'] = 'sourcemod';
$string['privacy:metadata:block_exaportcate:name_short'] = 'short title';
$string['privacy:metadata:block_exaportcate:shareall'] = 'shared for all? 0 - did not share; 1 - shared for all; 2 - shared for groups';
$string['privacy:metadata:block_exaportcate:internshare'] = 'internal share?';
$string['privacy:metadata:block_exaportcate:structure_shareall'] = 'shared as structure? : 0 - did not share; 1 - shared for all; 2 - shared for groups';
$string['privacy:metadata:block_exaportcate:structure_share'] = 'shared as structure? look also \'structure_shareall\'';
$string['privacy:metadata:block_exaportitem'] = 'user\'s page';
$string['privacy:metadata:block_exaportitem:userid'] = 'page\'s owner';
$string['privacy:metadata:block_exaportitem:type'] = 'type of page';
$string['privacy:metadata:block_exaportitem:categoryid'] = 'category id';
$string['privacy:metadata:block_exaportitem:name'] = 'name';
$string['privacy:metadata:block_exaportitem:url'] = 'url';
$string['privacy:metadata:block_exaportitem:intro'] = 'intro';
$string['privacy:metadata:block_exaportitem:timemodified'] = 'last modified time';
$string['privacy:metadata:block_exaportitem:courseid'] = 'course id';
$string['privacy:metadata:block_exaportitem:shareall'] = 'shared for all?';
$string['privacy:metadata:block_exaportitem:externaccess'] = 'external access?';
$string['privacy:metadata:block_exaportitem:externcomment'] = 'comment for externals';
$string['privacy:metadata:block_exaportitem:fileurl'] = 'url to file';
$string['privacy:metadata:block_exaportitem:exampid'] = 'related example id';
$string['privacy:metadata:block_exaportitem:langid'] = 'language id';
$string['privacy:metadata:block_exaportitem:source'] = 'source';
$string['privacy:metadata:block_exaportitem:sourceid'] = 'source id';
$string['privacy:metadata:block_exaportitem:iseditable'] = 'is editable?';
$string['privacy:metadata:block_exaportitem:example_url'] = 'Example url';
$string['privacy:metadata:block_exaportitem:parentid'] = 'parent id';
$string['privacy:metadata:block_exaportitemcomm'] = 'comments for pages';
$string['privacy:metadata:block_exaportitemcomm:itemid'] = 'id of page';
$string['privacy:metadata:block_exaportitemcomm:userid'] = 'author of comment';
$string['privacy:metadata:block_exaportitemcomm:entry'] = 'comment';
$string['privacy:metadata:block_exaportitemcomm:timemodified'] = 'last modified';
$string['privacy:metadata:block_exaportview'] = 'comments for page';
$string['privacy:metadata:block_exaportview:userid'] = 'owner of collection';
$string['privacy:metadata:block_exaportview:name'] = 'name';
$string['privacy:metadata:block_exaportview:description'] = 'description';
$string['privacy:metadata:block_exaportview:timemodified'] = 'last modified';
$string['privacy:metadata:block_exaportview:shareall'] = 'shared for all?';
$string['privacy:metadata:block_exaportview:externaccess'] = 'external access?';
$string['privacy:metadata:block_exaportview:externcomment'] = 'comment from external?';
$string['privacy:metadata:block_exaportview:langid'] = 'language id';
$string['privacy:metadata:block_exaportview:layout'] = 'layout of the collection';
$string['privacy:metadata:block_exaportview:sharedemails'] = 'shared emails list';
$string['privacy:metadata:block_exaportview:autofill_artefacts'] = 'enabled autofill for page';
$string['privacy:metadata:block_exaportresume'] = 'resume data';
$string['privacy:metadata:block_exaportresume:user_id'] = 'resume owner';
$string['privacy:metadata:block_exaportresume:courseid'] = 'course id';
$string['privacy:metadata:block_exaportresume:cover'] = 'cover content';
$string['privacy:metadata:block_exaportresume:interests'] = 'interests';
$string['privacy:metadata:block_exaportresume:goalspersonal'] = 'personal goals';
$string['privacy:metadata:block_exaportresume:goalsacademic'] = 'academic goals';
$string['privacy:metadata:block_exaportresume:goalscareers'] = 'careers goals';
$string['privacy:metadata:block_exaportresume:skillspersonal'] = 'personal skills';
$string['privacy:metadata:block_exaportresume:skillsacademic'] = 'academic skills';
$string['privacy:metadata:block_exaportresume:skillscareers'] = 'careers skills';
$string['privacy:metadata:core_files'] = 'Exabis ePortfolio stores files which have been uploaded by the user to form part of pages, resume entries and comments.';
$string['whyEportfolio'] = 'Why ePortfolio';
$string['whyEportfolio_description'] = '   <h4>Make Your Work Visible: Your Digital Portfolio</h4>
                <br>
                <p>You invest a lot of time and energy in tasks, projects, or further training. However, these results often disappear after submission or the end of the course, even though they reflect your skills, creativity, and knowledge.</p>
                <p>An ePortfolio gives you the opportunity to showcase your work, acquired skills, and learning progress. This creates a collection that you can not only document for yourself, but also share with teachers, institutions, or potential employers.</p>
                <p>From presentations and project reports to videos and certificates, your portfolio makes your achievements tangible. Microcredentials can also be integrated to highlight your successes in education and training.</p>
                <br>
                <h4>What is an ePortfolio?</h4>
                <br>
                <p> An ePortfolio is more than just a digital resume. It is a personal collection of your work that vividly demonstrates your abilities and experiences. Unlike a traditional CV, it provides real evidence: work samples, reflections, and the context in which you developed your skills.</p>
                <p>With Exabis ePortfolio, you can create multiple collections tailored to specific applications, job opportunities, or presentations. This way, you always highlight what is most relevant for the situation.</p>
                <br>
                <h4>How do you create your ePortfolio?</h4>
                <br>
                <ol>
                    <li><strong>Collect:</strong> Gather your work, including assignments, presentations, projects, videos, or similar items.</li>
                    <li><strong>Select:</strong> Choose your strongest pieces that best demonstrate your skills.</li>
                    <li><strong>Reflect:</strong> Add short descriptions to explain your competencies and the context in which they were developed.</li>
                    <li><strong>Build:</strong> Assemble your portfolio step by step and continue to refine it over time.</li>
                </ol>
                <p>Exabis ePortfolio makes this process simple, flexible, and efficient. You always stay in control of how you present yourself and your skills, making visible what makes you unique.</p>
';
$string['cofigureblock_cvinfo_help'] = 'You will see the current status of the selected items in your CV. The block content will be updated if you make changes to any items in your CV later.';
$string['cofigureblock_cvinfo_cover'] = 'About me';
$string['cofigureblock_cvinfo_cover_actual'] = 'add actual CV "About me" content';
$string['create_view_content_help_title'] = 'Craft Your Unique Story: Build Your Portfolio';
$string['create_view_content_help_text'] = '<ul>
                <li><strong>Plan your layout:</strong> Drag and drop building blocks and arrange them to tell your story. Use columns (available in the "layout" section) to plan your portfolio.</li>
                <li><strong>Organize for clarity:</strong> Use headers, links, and notes to structure your content effectively.</li>
                <li><strong>Personalize your style:</strong> Choose fonts and colours within the available options to add a touch of you.</li>
            </ul>
            <strong>Remember: Your e-portfolio tells the world about you and your skills. Make it clear, concise, and engaging!</strong>
            ';
$string['moreinfolink'] = 'Show more info ...';
$string['badges_help'] = 'The block with badges granted to you<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your badges</a>';
$string['view_preview_help_title'] = 'Preview';
$string['view_preview_help'] = 'Preview of your collection';
$string['block_exaport_used_layout'] = 'Used layout';
$string['block_exaport_used_layout_body'] = 'Change the layout if you have some appearance problems. Right now it is used only for pages list.';
$string['block_exaport_used_layout_moodle_bootstrap'] = 'Cards layout';
$string['block_exaport_used_layout_clean_old'] = 'Tiles layout (Old - ended of support from v4.6.7)';
// === Navigation area settings.
$string['settings_navigation_areas_heading'] = 'Navigation areas';
$string['settings_enable_whyeportfolio_head'] = 'Show "Why ePortfolio" area';
$string['settings_enable_whyeportfolio_body'] = 'Show or hide the "Why ePortfolio" navigation area.';
$string['settings_enable_resume_head'] = 'Show "My CV" area';
$string['settings_enable_resume_body'] = 'Show or hide the "My CV" navigation area.';
$string['settings_enable_views_head'] = 'Show "My Collections" area';
$string['settings_enable_views_body'] = 'Show or hide the "My Collections" navigation area.';
$string['settings_enable_shared_views_head'] = 'Show "Shared Collections" area';
$string['settings_enable_shared_views_body'] = 'Show or hide the "Shared Collections" navigation area.';
$string['settings_enable_shared_categories_head'] = 'Show "Shared Categories" area';
$string['settings_enable_shared_categories_body'] = 'Show or hide the "Shared Categories" navigation area.';
$string['settings_enable_importexport_head'] = 'Show "Import/Export" area';
$string['settings_enable_importexport_body'] = 'Show or hide the "Import/Export" navigation area.';
$string['settings_enable_category_distribution_head'] = 'Show "Preset structure" area';
$string['settings_enable_category_distribution_body'] = 'Show or hide the "Preset structure" navigation area.';
$string['settings_show_course_navbar_head'] = 'Show course navigation bar';
$string['settings_show_course_navbar_body'] = 'When enabled, the Moodle course navigation bar (Course, Participants, Grades, etc.) is shown on ePortfolio pages. Disable to show a cleaner interface without course tabs.';
$string['settings_items_display_defaults_heading'] = 'Item list display defaults';
$string['settings_items_display_defaults_description'] = 'Choose the default layout and presentation for item lists.';
$string['settings_default_folderlayout'] = 'Default folder display';
$string['settings_default_folderlayout_description'] = 'Show items as tiles or in a details table.';
$string['settings_default_folderlayout_details'] = 'Details';
$string['settings_default_folderlayout_tiles'] = 'Tiles';
$string['settings_default_layout'] = 'Default item list layout';
$string['settings_default_layout_description'] = 'Whether the item list uses hierarchical folders or a flat list.';
$string['settings_default_layout_flat'] = 'Flat';
$string['settings_default_layout_folder'] = 'Hierarchical folders';
$string['settings_allow_item_list_layout_changes'] = 'Allow users to change the item list layout';
$string['settings_allow_item_list_layout_changes_description'] = 'Turn this off to hide the layout controls and apply both defaults above to everyone. Saved choices take effect again when layout changes are allowed.';
$string['settings_portfolio_display_editing_heading'] = 'Portfolio display and editing';
$string['settings_show_item_intro_in_editor'] = 'Show short description in the Page editor';
$string['settings_show_item_intro_in_editor_description'] = 'Show the Short description field when creating or editing Pages. Existing descriptions are kept when this setting is off.';
$string['settings_allow_page_creation_from_file'] = 'Allow creating Pages from files';
$string['settings_allow_page_creation_from_file_description'] = 'Show Upload a file in the Create menu. After uploading a file, users can continue in the Page editor.';
$string['upload_a_file'] = 'Upload a file';
$string['upload_one_file_required'] = 'Choose exactly one file.';
$string['settings_hide_category_thumbnail'] = 'Hide category thumbnails';
$string['settings_hide_category_thumbnail_description'] = 'Hide category thumbnails and their upload controls. Existing images are kept and reappear when this setting is disabled.';
$string['areaisdisabled'] = 'This area has been disabled by the administrator.';
$string['settings_export_settings_heading'] = 'Export settings';
$string['settings_allow_portfolio_pdf_export'] = 'Allow exporting portfolio PDFs';
$string['settings_allow_portfolio_pdf_export_description'] = 'Show the Export PDFs action in My Portfolio and shared Categories.';
$string['export_portfolio_pdfs'] = 'Export PDFs';
$string['export_portfolio_pdf_download'] = 'Merge and download PDF';
$string['portfolio_pdf_preview_count'] = 'PDF attachments in merge order ({$a})';
$string['portfolio_pdf_preview_empty'] = 'There are no PDF attachments in the current selection.';
$string['portfolio_pdf_preview_unavailable'] = 'Some Pages or attachments could not be included.';
$string['portfolio_pdf_selection_changed'] = 'The PDFs have changed. Open the preview again to see the updated list.';
$string['portfolio_pdf_merge_failed'] = 'The PDFs could not be merged. Check for password protection or unsupported PDF formats.';
$string['settings_exaport_mysource'] = 'Source ID';
$string['settings_exaport_mysource_body'] = 'Automatically generated ID of this Exaport installation. This ID can not be changed';
$string['settings_exaport_wp_sso_url'] = 'Url to WordPress SSO receiver';
$string['settings_exaport_wp_sso_url_body'] = 'The url to server which is ready to recieve commands from exaport';
$string['settings_exaport_wp_sso_passphrase'] = 'WordPress SSO Passphrase';
$string['settings_exaport_wp_sso_passphrase_body'] = 'The Passphrase to connect with WordPress SSO receiver';
$string['settings_exaport_wp_sso_enabled'] = 'Enable WordPress SSO connection';
$string['settings_exaport_wp_sso_enabled_body'] = 'Enable WordPress connection. Options below must be configured';
$string['settings_exaport_wp_sso_error_no_url_configured'] = 'First set up the "block_exaport/wp_sso_url" option';
$string['settings_exaport_reload_settings_page'] = 'Reload';
$string['settings_exaport_wp_sso_error_no_passphrase_registered'] = 'The passphrase must be registered in the WordPress SSO server.';
$string['settings_exaport_wp_sso_how_to_get_secret'] = 'You need to register your "block_exaport/mysource" value into WordPress SSO server and get a secret code<br />Then you need to insert the secret code into field below and get the passphrase';
$string['settings_exaport_wp_sso_url_to_get_secret'] = 'Get the secret code';
$string['settings_exaport_wp_sso_enter_secret_placeholder'] = 'Enter the secret code';
$string['settings_exaport_wp_sso_request_passphrase_button'] = 'Request the passphrase';
$string['settings_exaport_wp_sso_passphrase_ok'] = 'The passphrase is configured';
$string['settings_exaport_wp_sso_test_passphrase_button'] = 'Test';
$string['settings_exaport_wp_sso_remove_passphrase_button'] = 'Remove the passphrase';
$string['wp_exported_view'] = 'Exported collection';
$string['wp_exported_view_hidden_in_wp'] = 'Exported but hidden in your WordPress';
$string['wp_exported_view_newer_than_wp'] = 'WordPress collection version is older than Moodle version';
$string['alwaysnotifywhenshare'] = 'Always notify when sharing';
$string['alwaysnotifywhenshare_description'] = 'When a sharing notification is triggered, notify all eligible recipients. Individual notification preferences are hidden and apply again when this setting is disabled.';

// Category distribution.
$string['exaport:distributecategories'] = 'Manage category distribution';
$string['settings_category_distribution_heading'] = 'Preset structure';
$string['settings_category_distribution_description'] = 'Configure starter templates for course-managed category and collection distribution';
$string['site_category_distribution'] = 'Create Categories for students';
$string['site_category_distribution_settings'] = 'Site-wide Category distribution';
$string['site_category_distribution_open'] = 'Open Category setup';
$string['site_category_distribution_intro'] = 'Distribute a private Category structure to each eligible student’s portfolio. Students qualify if they are actively enrolled with the Moodle Student role in at least one course with a directly added Exaport block.';
$string['site_category_distribution_preview'] = '{$a->students} eligible students across {$a->courses} courses. The preview estimates {$a->tocreate} top-level Categories to create and {$a->skipped} to skip. If a student already has a top-level Category with the same name, Moodle skips the entire branch, including its subcategories. Moodle rechecks student eligibility when the task runs, so these counts can change.';
$string['site_category_distribution_preview_button'] = 'Preview distribution';
$string['site_category_distribution_confirm'] = 'Create Categories';
$string['site_category_distribution_preview_again'] = 'Preview the distribution again before creating Categories.';
$string['site_category_distribution_queued'] = 'Category distribution queued. The results will appear in {$a} after Moodle runs the task.';
$string['site_category_distribution_queue_failed'] = 'The Category distribution could not be queued.';
$string['site_category_distribution_result'] = '{$a->created} Category trees created, {$a->skipped} skipped, {$a->failed} failed.';
$string['site_category_distribution_current_template'] = 'Current site-wide template';
$string['site_category_template_starter_missing'] = 'The starter template is unavailable.';
$string['site_category_template_invalid_move'] = 'Choose a parent outside this Category and its subcategories.';
$string['site_category_template_duplicate_name'] = 'A Category with this name already exists at this level.';
$string['site_category_template_conflicting_names'] = 'The template contains Categories with matching names at the same level. Rename or remove one before distributing.';
$string['settings_starter_templates'] = 'Starter Templates';
$string['settings_starter_templates_description'] = 'JSON array of starter templates for category distribution. Each template must have "name" and "tree" (with nested children).';
$string['settings_starter_view_templates'] = 'Starter Collection Templates';
$string['settings_starter_view_templates_description'] = 'JSON array of starter collection templates. Each template must have "name" and the technical key "views" (array of collection objects with name, description, share_to_teachers, and optional notify_teachers).';
$string['category_distribution'] = 'Preset structure';
$string['category_distribution_title'] = 'Preset structure';
$string['category_distribution_description'] = 'Manage and distribute category and collection structures to students';
$string['starter_template_select'] = 'Select Starter Template';
$string['no_starter_templates'] = 'No starter templates are available.';
$string['starter_template_load'] = 'Load Template';
$string['starter_template_load_confirm'] = 'Loading this template will replace the current template. This does not affect student categories until you distribute. Continue?';
$string['starter_template_loaded'] = 'Starter template loaded successfully';
$string['current_template'] = 'Current Course Template';
$string['template_empty'] = 'No template defined. Load a starter template or create categories manually.';
$string['add_root_category'] = 'Add Root Category';
$string['add_category'] = 'Add Category';
$string['add_subcategory'] = 'Add Subcategory';
$string['rename_category'] = 'Rename';
$string['move_category'] = 'Move';
$string['remove_from_template'] = 'Remove from Template';
$string['remove_from_template_confirm'] = 'Remove this category from the template? This does not delete student categories.';
$string['distribute_now'] = 'Distribute Now';
$string['auto_distribute_on_enrolment'] = 'Auto-distribute on new enrolments';
$string['distribution_in_progress'] = 'Distribution in progress...';
$string['distribution_complete'] = 'Distribution complete';
$string['distribution_summary'] = 'Distribution Summary';
$string['categories_created'] = 'Categories created: {$a}';
$string['categories_skipped'] = 'Categories skipped (already exist): {$a}';
$string['students_processed'] = 'Students processed: {$a}';
$string['no_students_enrolled'] = 'No students enrolled in this course';
$string['no_template_to_distribute'] = 'No template to distribute. Please create or load a template first.';
$string['distribution_error'] = 'Distribution error: {$a}';
$string['category_name_required'] = 'Category name is required';
$string['enter_parent_id'] = 'Enter parent category ID (0 for root)';
$string['template_must_have_one_root'] = 'Template must have exactly one root category';
$string['move_category_select_parent'] = 'Select new parent category';
$string['move_to_root'] = 'Move to root';
$string['category_moved'] = 'Category moved successfully';
$string['category_added'] = 'Category added successfully';
$string['category_renamed'] = 'Category renamed successfully';
$string['category_removed'] = 'Category removed from template';
$string['capability_required'] = 'You do not have permission to manage preset structure';
$string['invalid_template_json'] = 'Invalid template JSON format';
$string['share_to_teachers'] = 'Toggle: Shared Category';
$string['share_to_teachers_help'] = 'Future creations of this category will share those categories to the course teachers of this course';
$string['share_view_to_teachers'] = 'Toggle: Shared Collection';
$string['share_view_to_teachers_help'] = 'Share Collections created from this template with the course teachers.';
$string['template_notify_teachers'] = 'Notify teachers';
$string['template_notify_teachers_help'] = 'Notify the course teachers when a student chooses Save and notify on a Page in this shared Category.';
$string['view_template_notify_teachers_help'] = 'Notify the course teachers when a student chooses “Save collection and send notifications” in the shared Collection.';
$string['confirm_distribute_categories_title'] = 'Confirm Distribution';
$string['confirm_distribute_categories_body'] = 'Are you sure you want to distribute the category structure to all enrolled students? This will create categories for students who do not already have them. This action cannot be undone. Once distributed, the categories are created.';
$string['confirm_distribute_views_title'] = 'Confirm Distribution';
$string['confirm_distribute_views_body'] = 'Are you sure you want to distribute the collection templates to all enrolled students? This will create collections for students who do not already have them. This action cannot be undone. Once distributed, the collections are created.';
$string['distribute'] = 'Distribute';
$string['distribute_categories'] = 'Distribute Categories';
$string['distribute_categories_now'] = 'Distribute Categories Now';
// View distribution strings.
$string['view_distribution'] = 'Collection Distribution';
$string['view_distribution_description'] = 'Manage and distribute collection templates to students. Collections help students showcase their work.';
$string['starter_view_template_select'] = 'Select Starter Collection Template';
$string['current_view_template'] = 'Current Collection Template';
$string['view_template_empty'] = 'No collection in template. Add a collection to get started.';
$string['add_view'] = 'Add Collection';
$string['rename_view'] = 'Rename Collection';
$string['remove_view'] = 'Remove Collection';
$string['remove_view_confirm'] = 'Are you sure you want to remove this collection from the template? This will not delete existing student collections.';
$string['view_name_required'] = 'Collection name is required';
$string['view_added'] = 'Collection added to template';
$string['view_renamed'] = 'Collection renamed successfully';
$string['view_removed'] = 'Collection removed from template';
$string['distribute_views'] = 'Distribute Collections';
$string['distribute_views_now'] = 'Distribute Collections Now';
$string['auto_distribute_views_on_enrolment'] = 'Automatically distribute collections to new enrolments';
$string['no_views_to_distribute'] = 'No collection template defined to distribute';
$string['views_created'] = 'Collections created: {$a}';
$string['views_skipped'] = 'Collections skipped (already exist): {$a}';
$string['my_shares'] = 'My shares';
$string['shared_with_me'] = 'Shared with me';
$string['settings_enable_my_shares_head'] = 'Show "My shares" area';
$string['settings_enable_my_shares_body'] = 'Show or hide the "My shares" navigation area.';
$string['settings_enable_shared_with_me_head'] = 'Show "Shared with me" area';
$string['settings_enable_shared_with_me_body'] = 'Show or hide the "Shared with me" navigation area.';

// === Item content blocks ===
$string['mainsettings'] = 'Main settings';
$string['metadata'] = 'Metadata';
$string['addcontentblock'] = 'Add content';
$string['addlinkblock'] = 'Add link';
$string['addfileblock'] = 'Add files/media';
$string['contentblockadded'] = 'Content added.';
$string['editcontentblock'] = 'Edit content';
$string['deletecontentblock'] = 'Delete content';
$string['deletecontentblockconfirm'] = 'Delete this content block? Its files will also be permanently deleted.';
$string['privacy:metadata:block_exaportitemblock'] = 'Ordered content stored in a portfolio item.';
$string['privacy:metadata:block_exaportitemblock:itemid'] = 'The portfolio item containing the content block.';
$string['privacy:metadata:block_exaportitemblock:type'] = 'The type of content block.';
$string['privacy:metadata:block_exaportitemblock:sortorder'] = 'The position of the content block.';
$string['privacy:metadata:block_exaportitemblock:title'] = 'The optional content block title.';
$string['privacy:metadata:block_exaportitemblock:content'] = 'The content block text or linked-information selection.';
$string['privacy:metadata:block_exaportitemblock:contentformat'] = 'The format of the content block text.';
$string['privacy:metadata:block_exaportitemblock:url'] = 'The URL stored in a link content block.';
$string['privacy:metadata:block_exaportitemblock:timecreated'] = 'When the content block was created.';
$string['privacy:metadata:block_exaportitemblock:timemodified'] = 'When the content block was last changed.';

// === Item competences ===
$string['competencessection'] = 'Competences';
$string['addcompetences'] = 'Add competences';
$string['collapsecomps'] = 'Collapse all';
$string['previouslyassignedcompetences'] = 'Previously assigned competences';
$string['unavailablecompetence'] = 'Unavailable competence';

// === Sharing form ===
$string['sharing_enable'] = 'Enable sharing';
$string['sharing_enable_help'] = 'When sharing is disabled, nobody else can access this content. Saving will remove the current people and group assignments.';
$string['sharing_status_on'] = 'Sharing on';
$string['sharing_status_off'] = 'Sharing off';
$string['sharing_disable_title'] = 'Disable sharing?';
$string['sharing_disable_confirm'] = 'Saving with sharing disabled will revoke access and remove the current people and group assignments.';
$string['sharing_external_heading'] = 'Public link';
$string['sharing_internal_heading'] = 'People and groups';
$string['sharing_email_heading'] = 'Email invitations';
$string['sharing_audience'] = 'Who can access this?';
$string['sharing_everyone'] = 'Everyone with an account';

$string['exacompupdaterequired'] = 'Exaport cannot be installed or upgraded with the existing Exacomp. Please update the Exacomp code to version {$a} or later first, then retry the Moodle upgrade. Exaport can also be used without Exacomp.';

$string['settings_disable_sharegroups_head'] = 'Disable sharing with groups';

$string['settings_disable_sharegroups_body'] = 'Hide group sharing for categories, items and collections and deactivate existing group access. Saved group assignments become active again when group sharing is re-enabled, unless they have been changed or removed. <a href="{$a}">Click here to remove existing group shares.</a>';

$string['sharing_groups_disabled'] = 'Group sharing is disabled by the administrator. Existing group assignments are kept.';

$string['delete_all_sharegroups'] = 'Remove all existing group shares from items, categories and collections? Saved group assignments will be deleted and will not be restored when group sharing is re-enabled. Other sharing methods remain unchanged.';

$string['settings_sharing_courses_with_block_only'] = 'Only list courses with an Exabis ePortfolio block when sharing';
$string['other_shared_users_course'] = 'Other users';
$string['settings_sharing_courses_with_block_only_description'] = 'Restrict the course list for selecting recipients to enrolled courses where an Exabis ePortfolio block has been added directly (including hidden blocks). Existing recipients outside those courses remain editable under "Other users". Global user search, existing access and "Everyone with an account" are unchanged.';

$string['sharing_load_more_users'] = 'Load all users of this course …';
$string['sharing_load_users_error'] = 'The user list could not be loaded. Please try again.';
$string['sharing_users_not_ready'] = 'The recipient list is incomplete. Please wait for it to load, or reload the page before saving.';
$string['sharing_load_groups_error'] = 'The group list could not be loaded. Please try again.';
$string['sharing_groups_not_ready'] = 'The group selection is not ready. Please wait for it to load, or retry loading it before saving.';

$string['settings_enable_copy_root_naming'] = 'Allow course-based naming of copied templates';
$string['settings_enable_copy_root_naming_description'] = 'Allow courses to rename the first root of their copied category template during course copy or restore. Existing portfolio categories and the source template are never changed.';
$string['settings_copied_template_root_name'] = 'Copied template root name pattern';
$string['settings_copied_template_root_name_description'] = 'Use {coursefullname} for the destination course’s full name. An empty pattern uses Ausbildungsdokumente {coursefullname}. Names are shortened to the existing limit of 255 characters.';
$string['rename_root_on_copy'] = 'Name the first template root after the destination course when copying';
$string['rename_root_on_copy_help'] = 'This option is copied with the course. Only the first top-level category of the newly copied template is renamed. The current template and existing portfolio categories remain unchanged. Later course name changes have no automatic effect.';
$string['copy_root_naming_disabled'] = 'Automatic naming of copied templates is disabled by the administrator.';

// Historical migration findings.
$string['migrationissues'] = 'Migration issues';
$string['migrationissuesintro'] = 'Review the file problems recorded during upgrade. This history remains after files are restored and does not describe current file health.';
$string['migrationissuesrecorded'] = 'Files with problems recorded during upgrade: {$a}.';
$string['audititemcontentreportfiles'] = 'File migration counts describe file records and references.';
// Describe the verified migration result in the administrator report.
$string['audititemcontentreportverification'] = 'Migrated file references were verified against their source metadata.';
$string['itemcontentmigrationpaused'] = 'The item-content migration has reached its time budget for this upgrade attempt. Completed items have been saved. Restart the Moodle upgrade to continue; completed items will not be duplicated. The migration completion savepoint has not been recorded.';
$string['audititemcontentscope'] = 'This audit checks database records, file references and their relationships. It reports the current state, including inconsistencies that may already have existed before migration. A finding does not by itself mean that the migration caused the problem.';
$string['migrationissueshelp'] = 'This read-only history documents file problems observed during upgrade. File records were migrated with their content hashes preserved; missing or damaged bytes were not repaired. Repair storage access or restore the original bytes from a verified backup. No migration retry is needed. Findings remain as historical evidence and do not describe current file health. A missing destination means its record copy was not completed or no destination was recorded.';
$string['migrationissuessummary'] = 'Recorded findings: {$a->issues_recorded}. Affected files: {$a->files_affected}. Affected items: {$a->items_affected}.';
$string['migrationitemid'] = 'Item ID';
$string['migrationownerid'] = 'Owner ID';
$string['migrationfileid'] = 'Original file ID';
$string['migrationdestinationid'] = 'Migrated file ID';
$string['migrationcontenthash'] = 'Expected content hash';
$string['migrationreason'] = 'Reason';
$string['migrationfirstseen'] = 'First observed';
$string['migrationlastseen'] = 'Last observed';
$string['migrationattempts'] = 'Failed observations';
$string['migrationtimecopied'] = 'File record migrated';
$string['privacy:metadata:block_exaportmigissue'] = 'History of file problems observed during migration.';
$string['privacy:metadata:block_exaportmigissue:ownerid'] = 'Owner of the affected item.';
$string['privacy:metadata:block_exaportmigissue:itemid'] = 'Affected portfolio item.';
$string['privacy:metadata:block_exaportmigissue:fileid'] = 'Original file record.';
$string['privacy:metadata:block_exaportmigissue:destinationid'] = 'Migrated file record.';
$string['privacy:metadata:block_exaportmigissue:contenthash'] = 'Expected content hash at migration time.';
$string['privacy:metadata:block_exaportmigissue:reason'] = 'Observed file-content problem.';
$string['privacy:metadata:block_exaportmigissue:times'] = 'Observation and file-record migration timestamps.';
$string['privacy:metadata:block_exaportmigissue:attempts'] = 'Number of failed observations.';
$string['privacy:metadata:block_exaportmigissue:migrationversion'] = 'Migration identifier.';

$string['linkedcontentnotice'] = 'Choose the information to display. Changes to selected information also appear in shared items. New CV entries and badges are not added automatically.';
$string['linkedcontentselectionrequired'] = 'Select at least one available field, CV entry or earned badge.';
$string['linkedcontentmissing'] = 'The selected information is no longer available. Edit this block to update its selection.';
$string['linkedbadgeissued'] = 'Awarded: {$a}';
$string['linkedbadgeexpires'] = 'Expires: {$a}';

// Document-upload User tours.
$string['uploadtour_create_name'] = 'Exaport: Upload a document';
$string['uploadtour_create_description'] = 'Explains where to upload documents and how to save a portfolio page with its content.';
$string['uploadtour_title_title'] = 'Upload a document';
$string['uploadtour_title_content'] = 'In <strong>“Content”</strong>, click <strong>“+”</strong> and choose <strong>“File”</strong>. Upload your file, click <strong>“Add”</strong>, then choose <strong>“Save and close”</strong> to keep the Page and its content.';
$string['uploadtour_save_title'] = 'Save your page';
$string['uploadtour_save_content'] = 'Give your Page a title, then choose <strong>“Save and close”</strong> to save the Page and its content. <strong>“Cancel”</strong> discards unsaved changes.';
$string['uploadtour_content_name'] = 'Exaport: Add documents through Content';
$string['uploadtour_content_description'] = 'Shows how to add documents and save content changes.';
$string['uploadtour_content_title'] = 'Add content to your page';
$string['uploadtour_content_content'] = 'Use <strong>“Content”</strong> for documents, text and links. Changes are saved only when you save the page. <strong>“Cancel”</strong> on this form discards unsaved changes.';
$string['uploadtour_file_title'] = 'Upload a document';
$string['uploadtour_file_content'] = 'Choose <strong>“+”</strong>, then <strong>“File”</strong>. Upload your document and choose <strong>“Apply”</strong> to return to this form. Choose <strong>“Save and close”</strong> to save the page and its content.';

$string['itemeditorinvalid'] = 'Some page changes are missing or invalid. Your changes have not been saved.';
$string['itemeditorpendinghint'] = 'Saving your changes';
$string['itemeditorlocked'] = 'This page can no longer be edited. Your pending changes are shown below, but nothing has been saved.';
$string['deletecontentblockpendingconfirm'] = 'Remove this content block? The removal takes effect when you save the page. Cancel on the page form discards the removal.';

// Pending content actions and saving help.
$string['itemeditorcontentlabel'] = 'Add the main content here';
$string['itemeditorapplychanges'] = 'Apply changes';
$string['itemeditorpendinghint_help'] = 'Save the page when you are finished. Cancel discards unsaved changes.';
