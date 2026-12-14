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

return [
    'translation:language' => [
        'Deutsch',
        'English',
    ],
    'translation:person' => [
        'Andreas Riepl',
        'Andreas Riepl',
    ],
    'translation:organisation' => [
        'GTN GmbH',
        'GTN GmbH',
    ],
    'translation:email' => [
        'ariepl.work@gmail.com',
        'ariepl.work@gmail.com',
    ],

    // === Main ===
    // Shown in admin plugin list.
    'pluginname' => [
        'Exabis ePortfolio',
        'Exabis ePortfolio',
    ],
    // === Shown in block title and all headers.
    'blocktitle' => [
        'Exabis ePortfolio',
        'Exabis ePortfolio',
    ],
    'exaport:use' => [
        'Nutzung',
        'Use allowed',
    ],
    'exaport:addinstance' => [
        'Exabis ePortfolio zum Kurs hinzuf&uumlgen',
        'add Exabis ePortfolio to the course',
    ],
    'exaport:myaddinstance' => [
        'Exabis ePortfolie zur Startseite hinzuf&uumlgen',
        'add Exabis ePortfolio on My home',
    ],
    'exaport:export' => [
        'Export von SCORM-Dateien',
        'Export of SCORM-Files',
    ],
    'exaport:import' => [
        'Import von SCORM-Dateien',
        'Import of SCORM-Files',
    ],
    'exaport:importfrommoodle' => [
        'Import von Moodle',
        'Import from Moodle',
    ],
    'exaport:shareintern' => [
        'Internes Teilen von Sammelmappen',
        'Internal sharing of collections',
    ],
    'exaport:shareextern' => [
        'Externes Teilen von Sammelmappen',
        'External sharing of collections',
    ],
    'exaport:allowposts' => [
        'Kommentare erlauben',
        'Allow posting',
    ],
    'exaport:competences' => [
        'Kompetenzen erlauben',
        'Allow competences',
    ],
    'exaport:audititemcontent' => [
        'Inhalte von Exaport-Einträgen prüfen',
        'Audit Exaport item content',
    ],
    'audititemcontent' => [
        'Prüfung der Migration von Eintragsinhalten',
        'Item-content migration audit',
    ],
    'audititemcontentaction' => [
        'Empfohlene Maßnahme',
        'Action',
    ],
    'audititemcontentaffecteditems' => [
        'Betroffene Einträge',
        'Affected items',
    ],
    'audititemcontentcode' => [
        'Befundcode',
        'Finding code',
    ],
    'audititemcontentcount' => [
        'Anzahl',
        'Count',
    ],
    'audititemcontentcurrentaudit' => [
        'Aktuelle Prüfung der Datenbank und Dateiverweise',
        'Current database and file-reference checks',
    ],
    'audititemcontentdownloadjson' => [
        'Prüfung ausführen und JSON herunterladen',
        'Run audit and download JSON',
    ],
    'audititemcontentfilters' => [
        'Prüfumfang',
        'Audit scope',
    ],
    'audititemcontentguidance' => [
        'Details und Empfehlungen',
        'Details and guidance',
    ],
    'audititemcontenthistoricalreport' => [
        'Bericht zur abgeschlossenen Migration',
        'Historical migration report',
    ],
    'audititemcontentinformation' => [
        'Zusätzliche Kennzahlen',
        'Informational counts',
    ],
    'audititemcontentinvalidreport' => [
        'Der gespeicherte Migrationsbericht konnte nicht gelesen werden.',
        'The stored migration report could not be decoded.',
    ],
    'audititemcontentitemid' => [
        'Eintrags-ID',
        'Item ID',
    ],
    'audititemcontentitemid_help' => [
        'Lassen Sie das Feld leer, um die gesamte Moodle-Instanz zu prüfen. Geben Sie eine positive Eintrags-ID ein, um die Prüfung auf Befunde zu beschränken, die diesem Eintrag zugeordnet werden können.',
        'Leave empty for a site-wide audit, or enter a positive item ID to restrict attributable checks.',
    ],
    'audititemcontentnofindings' => [
        'Die Prüfung der Datenbank und Dateiverweise war erfolgreich.',
        'Database and file-reference checks passed.',
    ],
    'audititemcontentnoreport' => [
        'Es ist kein Bericht zu einer abgeschlossenen Migration von Eintragsinhalten gespeichert (Berichtskennung 2026101902).',
        'No completed item-content migration report is stored (report identifier 2026101902).',
    ],
    'audititemcontentopen' => [
        'Prüfung öffnen',
        'Open audit',
    ],
    'audititemcontentorphanlegacyfile' => [
        'Es existieren alte Dateien ohne zugehörigen Eintrag. Eine bekannte Ursache in früheren Versionen war das Löschen einer Kategorie, bei dem Einträge entfernt wurden, ihre Dateien jedoch erhalten blieben. Die Migration behält diese verwaisten Dateien bei, da die zugehörigen Einträge nicht mehr existieren.',
        'Legacy files without a parent item exist. A known cause in earlier versions was category deletion that removed items but left their associated files behind. The migration preserves these orphaned files because their parent items no longer exist.',
    ],
    'audititemcontentperformancewarning' => [
        'Bei einer großen Moodle-Installation kann die Prüfung der gesamten Instanz einige Zeit dauern. Sie startet erst, wenn Sie dieses Formular absenden.',
        'A site-wide audit may take time on a large installation. The audit runs only when you submit this form.',
    ],
    'audititemcontentpositive' => [
        'Geben Sie eine positive Eintrags-ID ein.',
        'Enter a positive item ID.',
    ],
    'audititemcontentreadonlynotice' => [
        'Die Prüfung greift ausschließlich lesend auf die Inhalte zu. Sie migriert, repariert, verschiebt, erstellt und löscht keine Inhalte.',
        'This audit is read-only. It never migrates, repairs, moves, creates, or deletes content.',
    ],
    'audititemcontentrelatedids' => [
        'IDs zugehöriger Datensätze',
        'Related record IDs',
    ],
    'audititemcontentreportfiles' => [
        'Die Anzahl migrierter Dateien bezieht sich auf Dateidatensätze und Dateiverweise.',
        'File migration counts describe file records and references.',
    ],
    // Describe the verified migration result in the administrator report.
    'audititemcontentreportverification' => [
        'Die migrierten Dateiverweise wurden mit den ursprünglichen Metadaten verglichen.',
        'Migrated file references were verified against their source metadata.',
    ],
    'itemcontentmigrationpaused' => [
        'Das Zeitbudget der Migration von Eintragsinhalten für diesen Upgrade-Versuch wurde erreicht. Abgeschlossene Einträge wurden gespeichert. Starten Sie das Moodle-Upgrade erneut, um fortzufahren; abgeschlossene Einträge werden nicht dupliziert. Der abschließende Migrations-Speicherpunkt wurde noch nicht gesetzt.',
        'The item-content migration has reached its time budget for this upgrade attempt. Completed items have been saved. Restart the Moodle upgrade to continue; completed items will not be duplicated. The migration completion savepoint has not been recorded.',
    ],
    'audititemcontentreportmeta' => [
        'Berichtskennung {$a->version}, abgeschlossen am {$a->completed}.',
        'Report identifier {$a->version}, completed {$a->completed}.',
    ],
    'audititemcontentscope' => [
        'Diese Prüfung kontrolliert Datenbankeinträge, Dateiverweise und deren Zuordnung. Sie zeigt den aktuellen Zustand, einschließlich Unstimmigkeiten, die möglicherweise schon vor der Migration bestanden. Ein Befund bedeutet für sich allein nicht, dass die Migration das Problem verursacht hat.',
        'This audit checks database records, file references and their relationships. It reports the current state, including inconsistencies that may already have existed before migration. A finding does not by itself mean that the migration caused the problem.',
    ],
    'audititemcontentrun' => [
        'Prüfung ausführen',
        'Run audit',
    ],
    'audititemcontentsamplelimit' => [
        'Höchstzahl der Beispiel-IDs',
        'Sample limit',
    ],
    'audititemcontentsamplelimit_help' => [
        'Legt fest, wie viele IDs pro Befund höchstens zur Diagnose angezeigt werden. Zulässig sind 1 bis 1000.',
        'Maximum diagnostic IDs shown for each finding, from 1 to 1000.',
    ],
    'audititemcontentsamplerange' => [
        'Geben Sie für die Höchstzahl der Beispiel-IDs einen Wert zwischen 1 und 1000 ein.',
        'Enter a sample limit from 1 to 1000.',
    ],
    'audititemcontentsamples' => [
        'Beispiel-IDs',
        'Bounded sample IDs',
    ],
    'audititemcontentseverity' => [
        'Schweregrad',
        'Severity',
    ],
    'audititemcontentsummary' => [
        'Prüfung der Datenbank und Dateiverweise: {$a->errors} Fehlerbefunde, {$a->warnings} Warnbefunde.',
        'Database and file-reference checks: {$a->errors} error findings, {$a->warnings} warning findings.',
    ],
    'audititemcontentvalue' => [
        'Wert',
        'Value',
    ],
    'audititemcontentverbose' => [
        'Zusätzliche Kennzahlen und IDs zugehöriger Datensätze anzeigen',
        'Show informational and related record IDs',
    ],
    'audititemcontentverbose_help' => [
        'Zeigt zusätzliche Kennzahlen und eine begrenzte Zahl weiterer Datensatz-IDs an. Sensible Werte bleiben ausgeblendet.',
        'Shows additional bounded identifiers and informational counts. Sensitive values remain hidden.',
    ],
    'exaport:viewartifactsfromstudents' => [
        'Portfolioseiten der eigenen Teilnehmer/innen sehen',
        'Can see portfolio pages of own students',
    ],
    'new' => [
        'Neu',
        'New',
    ],
    'addbookmark' => [
        'Lesezeichen hinzufügen',
        'Add bookmark',
    ],
    'addcategory' => [
        'Kategorie hinzufügen',
        'Add category',
    ],
    'attachment' => [
        'Anhang',
        'attachment',
    ],
    'attachincluded' => [
        'Anhang?',
        'attachment?',
    ],
    'awaiting' => [
        '(\\$a wartend)',
        '($a awaiting)',
    ],
    'back' => [
        'Zurück',
        'Back',
    ],
    'cancel_edit_comment' => [
        'Kommentarbearbeitung abbrechen',
        'cancel comment editing',
    ],
    'close' => [
        'Schließen',
        'close',
    ],
    'backtocourse' => [
        'Zurück zum Kurs',
        'Back to course',
    ],
    'categories' => [
        'Kategorien',
        'Categories',
    ],
    'explaincategories' => [
        '<span class=\'block_eportfolio_bold\'>Kategorien:</span> Hier können Sie die Kategorien einsehen und bearbeiten.',
        'Categories: here you can create and modify categories',
    ],
    'category' => [
        'Kategorie',
        'Category',
    ],
    'categoryhead' => [
        'Bezeichnung der Kategorie',
        'Category name',
    ],
    'categorysaved' => [
        'Kategorie hinzugefügt.',
        'Category added.',
    ],
    'categoryedited' => [
        'Kategorie gespeichert.',
        'Category saved.',
    ],
    'categorydeleted' => [
        'Kategorie gelöscht.',
        'Category deleted.',
    ],
    'parentcategory' => [
        'Übergeordnete Kategorie',
        'Parent category',
    ],
    'rootcategory' => [
        'Wurzel',
        'Root',
    ],
    'invalidparentcategory' => [
        'Wählen Sie bitte eine gültige übergeordnete Kategorie.',
        'Please select a valid parent category.',
    ],
    'date' => [
        'Datum',
        'Date',
    ],
    'dontincludeurl' => [
        'Diese Option auswählen, um die Verknüpfung zwischen Lesezeichen und URL aufzuheben',
        'Check this box to unassociate the bookmark with the URL',
    ],
    'duplicatedurl' => [
        'Diese URL ist bereits bei den Lesezeichen vorhanden.',
        'You already have this URL bookmarked.',
    ],
    'editcategories' => [
        'Kategorien bearbeiten',
        'edit categories',
    ],
    'explaining' => [
        'Das ePortfolio-System kann verwendet werden um Webadressen, Dateien, Notizen und Kommentare zu verwalten.',
        'The Portfolio can be used to store web addresses, files, and notes, allowing users to jot down insights or brief comments',
    ],
    'explainingmoredata' => [
        '<strong>Dies ist Ihr Bereich, um Belege für Ihren Lernweg zu sammeln.</strong>
			<ul>
				<li><strong>Fügen Sie Ihre besten Arbeiten hinzu:</strong> Laden Sie Dateien, Weblinks oder Beschreibungen von Projekten, Präsentationen und mehr hoch.</li>
				<li><strong>Reflektieren Sie über Ihre Erfahrungen:</strong> Erklären Sie für jeden Eintrag, was Sie gelernt haben, welche Herausforderungen Sie bewältigt haben und welche Erfolge Sie erzielt haben.</li>
			</ul>
			<strong>Betrachten Sie jeden Eintrag als eine Art Geschichte, die Ihre Fähigkeiten und Ihr Wissen beschreibt.</strong>',
        '<strong>This is your space to gather evidence of your learning journey.</strong>
            <ul>
                <li><strong>Add your best work:</strong> Upload files, web links, or descriptions of projects, presentations, and more.</li>
                <li><strong>Reflect on your experiences:</strong> Explain what you learned, the challenges you faced, and your achievements for each piece.</li>
            </ul>
            <strong>Think of each item as a story highlighting your skills and knowledge.</strong>',
    ],
    'explaininglink' => [
        '<span class=\'block_eportfolio_bold\'>Externe Links:</span> Diese Links können mit anderen Kursteilnehmer/innen ausgetauscht werden.',
        'Links.  These links may be shared with all authorized course members.',
    ],
    'explainingfile' => [
        '<span class=\'block_eportfolio_bold\'>Dateien:</span> Diese Dateien können mit anderen Kursteilnehmer/innen ausgetauscht werden.',
        'Files. These files may be shared with all authorized course members.',
    ],
    'explainingnote' => [
        '<span class=\'block_eportfolio_bold\'>Notizen:</span> Diese Notizen können mit anderen Kursteilnehmer/innen ausgetauscht werden.',
        'Notes. These notes may be shared with all authorized course members.',
    ],
    'explainingshare' => [
        'Um den Link für andere Teilnehmer/innen zu veröffentlichen, klicken Sie auf den jeweiligen Namen und speichern Sie dann die Änderungen. Sie können mehrere Teilnehmer/innen auswählen.',
        'To allow a participant to see the link, click on their name and then click on Save Changes. You can choose more than one participant.',
    ],
    'explainingshared' => [
        'Folgende Teilnehmer/innen haben veröffentlichte Links, Dateien bzw. Notizen.',
        'These participants have shared some of their external links, files or notes.',
    ],
    'explainingsharefile' => [
        'Um die Datei für andere Teilnehmer/innen zu veröffentlichen, klicken Sie auf den jeweiligen Namen und speichern Sie dann die Änderungen. Sie können mehrere Teilnehmer/innen auswählen.',
        'To allow a participant to see the file, click on their name and then click on Save Changes.  You can choose more than one participant.',
    ],
    'explainingsharenote' => [
        'Um die Notiz für andere Teilnehmer/innen zu veröffentlichen, klicken Sie auf den jeweiligen Namen und speichern Sie dann die Änderungen. Sie können mehrere Teilnehmer/innen auswählen.',
        'To allow a participant to see the note, click on their name and then click on Save Changes.  You can choose more than one participant.',
    ],
    'file' => [
        'Datei',
        'File',
    ],
    'iconfile' => [
        'Miniaturansicht',
        'Thumbnail',
    ],
    'iconfile_help' => [
        'Dieses Feld dient nur für ein Vorschaubild.',
        'Use this field for a preview image.',
    ],
    'firstnameshared' => [
        'Vorname',
        'First Name',
    ],
    'go' => [
        'Go!',
        'Go!',
    ],
    'hidesummary' => [
        '(Gesamtaufstellung ausblenden)',
        '(hide summary)',
    ],
    'managecategories' => [
        'Kategorien verwalten',
        'Manage categories',
    ],
    'mandatoryfields' => [
        'Eine Kategorienbezeichnung und eine kurze Beschreibung sind erforderlich. Bitte füllen Sie beides aus.',
        'The field\'s name, category and intro are required. Please fill them in.',
    ],
    'mandatoryfieldsforcat' => [
        'Eine Feldbezeichnung ist erforderlich. Bitte füllen Sie diese aus.',
        'The field name is required. Please fill them in.',
    ],
    'myportfolio' => [
        'Mein Portfolio',
        'My Portfolio',
    ],
    'aboutmyportfolio' => [
        'Über mein Portfolio',
        'About My Portfolio',
    ],
    'myportfoliotitle' => [
        'ePortfolio-Modul: Fügen Sie hier Links und Dateien hinzu.',
        'Exabis ePortfolio module: Add your links and files here.',
    ],
    'newlink' => [
        'Neuen externen Link hinzufügen',
        'Add new link',
    ],
    'newfile' => [
        'Neue Datei hinzufügen',
        'Add new file',
    ],
    'newnote' => [
        'Neue Notiz hinzufügen',
        'Add new note',
    ],
    'nocategories' => [
        '(bisher gibt es noch keine Kategorien)',
        '(no categories yet)',
    ],
    'nobookmarksall' => [
        '(bisher gibt es noch keine Eintr&auml;ge)',
        '(no items yet)',
    ],
    'nobookmarkslink' => [
        '(bisher gibt es noch keine Links)',
        '(no links yet)',
    ],
    'nobookmarksfile' => [
        '(bisher gibt es noch keine Dateien)',
        '(no files yet)',
    ],
    'nobookmarksnote' => [
        '(bisher gibt es noch keine Notizen)',
        '(no notes yet)',
    ],
    'noentry' => [
        'Kein Eintrag',
        'No entry',
    ],
    'note' => [
        'Notiz',
        'Note',
    ],
    'notetitle' => [
        'Notiz',
        'Note',
    ],
    'shared_views' => [
        'Geteilte Sammelmappen',
        'Shared Collections',
    ],
    'showall' => [
        'auch andere Kurse anzeigen',
        'Show Other Courses Too',
    ],
    'showcourse' => [
        'nur diesen Kurs anzeigen',
        'Show This Course Only',
    ],
    'showsummary' => [
        '(Gesamtaufstellung einblenden)',
        '(show summary)',
    ],
    'strshare' => [
        'Teilen',
        'Share',
    ],
    'strunshare' => [
        'Veröffentlichung zurücknehmen',
        'Unshare',
    ],
    'summary' => [
        'Gesamtaufstellung (optional)',
        'Summary (optional)',
    ],
    'url' => [
        'URL',
        'URL',
    ],
    'maincategory' => [
        'Hauptkategorie',
        'Main category',
    ],
    'subcategory' => [
        'Unterkategorie',
        'Sub category',
    ],
    'accessoptions' => [
        'Wer hat Zugriff?',
        'Who has access?',
    ],
    'shareallexceptthose' => [
        'Zugriff für <span class=\'block_eportfolio_bold\'>alle</span> (auch jene, die hier nicht angezeigt werden) mit Ausnahme der folgenden Nutzer/innen',
        'Access for <span class=\'block_eportfolio_bold\'>all</span> (even those who aren\'t listed here) except the following users',
    ],
    'sharenoneexceptthose' => [
        'Zugriff für <span class=\'block_eportfolio_bold\'>niemanden</span> außer für folgende Nutzer/innen',
        'Access for <span class=\'block_eportfolio_bold\'>nobody</span> except the following users',
    ],
    'internalaccessall' => [
        'Zugriff für <span class=\'block_eportfolio_bold\'>alle</span>',
        'Access for <span class=\'block_eportfolio_bold\'>all</span>',
    ],
    'internalaccessusers' => [
        'Zugriff nur für folgende Nutzer/innen',
        'Access only for the following users',
    ],
    'internalaccessgroups' => [
        'Zugriff für folgende Gruppen',
        'Access only for the following groups',
    ],
    'externaccess' => [
        'externer ePortfolio-Link',
        'external ePortfolio-Link',
    ],
    'emailaccess' => [
        'Per E-Mail teilen',
        'Share by Email',
    ],
    'emailaccessdescription' => [
        'Geben Sie eine E-Mail-Adresse pro Zeile ein.<br />Jede Adresse erhält einen eindeutigen Link mit Zugriff auf diese Sammelmappe. Wenn Sie eine Adresse entfernen, erlischt der Zugriff über den zugehörigen Link.',
        'Enter one email address per line.<br />Each recipient receives a unique link to this collection. If you remove an address, access through its link is revoked.',
    ],
    'emailaccessmessagesubject' => [
        'Eine Sammelmappe wurde mit Ihnen geteilt',
        'New shared collection for you',
    ],
    'emailaccessmessage' => [
        'Hallo! {$a->sendername} hat die Sammelmappe "{$a->viewname}" mit Ihnen geteilt. Sie kann hier abgerufen werden: {$a->url}',
        'Hello! {$a->sendername} has shared the collection "{$a->viewname}" for you. You can view it here: {$a->url}',
    ],
    'emailaccessmessageHTML' => [
        'Hallo!<br />{$a->sendername} hat die Sammelmappe "{$a->viewname}" mit Ihnen geteilt.<br />Sie kann <a href="{$a->url}">hier</a> abgerufen werden',
        'Hello!<br />{$a->sendername} has shared the collection "{$a->viewname}" for you.<br />You can view it <a href="{$a->url}">here</a>.',
    ],

    // 'emailaccessmessagesubject_updatedview' => [
    //     'Ich habe ein Eportfolio aktualisiert, welches ich mit Ihnen geteilt habe',
    //     'I updated an eportfolio view I shared with you',
    // ],
    'emailaccessmessagesubject_updatedview' => [
        '{$a->sendername} hat Änderungen an einer Sammelmappe vorgenommen, die mit Ihnen geteilt ist.',
        '{$a->sendername} made changes to a collection shared with you.',
    ],
    'emailaccessmessage_updatedview' => [
        'Hallo! {$a->sendername} hat die mit Ihnen geteilte Sammelmappe "{$a->viewname}" aktualisiert. Sie kann hier abgerufen werden: {$a->url}',
        'Hello! {$a->sendername} has updated the collection "{$a->viewname}" they shared with you. You can view it here: {$a->url}',
    ],
    'emailaccessmessageHTML_updatedview' => [
        'Hallo!<br />{$a->sendername} hat die mit Ihnen geteilte Sammelmappe "{$a->viewname}" aktualisiert.<br />Sie kann <a href="{$a->url}">hier</a> abgerufen werden',
        'Hello!<br />{$a->sendername} has updated the collection "{$a->viewname}" they shared with you.<br />You can view it <a href="{$a->url}">here</a>.',
    ],

    'showallusers' => [
        'Nutzer/innen aus allen meinen Kursen anzeigen',
        'Show users of all my courses',
    ],
    'showcourseusers' => [
        'Nur Nutzer/innen des aktuellen Kurses anzeigen',
        'Show only users of the course',
    ],
    'sharedpersons' => [
        'Personen mit ver&ouml;ffentlichten Portfolios',
        'Persons with shared Portfolios',
    ],
    'moodleimport' => [
        'Import aus Moodle-Aufgaben',
        'Import from Moodle-assignments',
    ],
    'nomoodleimportyet' => [
        'Im Moment sind noch keine Abgaben vorhanden!',
        'At the moment you have no submission at any assignment!',
    ],
    'deletecategoryconfirm' => [
        'Möchten Sie die Kategorie "{$a->name}" wirklich löschen? Alle Einträge in dieser Kategorie und alle Unterkategorien werden gelöscht!',
        'Do you really want to delete the category "{$a->name}"? All entries in this category and all subcategories will be deleted!',
    ],
    'name' => [
        'Name',
        'Name',
    ],
    'role' => [
        'Rolle',
        'Role',
    ],
    'nousersfound' => [
        'Keine Nutzer/innen gefunden',
        'No users found',
    ],
    'delete' => [
        'Löschen',
        'Delete',
    ],
    'add' => [
        'Hinzufügen',
        'Add',
    ],
    'edit' => [
        'Bearbeiten',
        'Edit',
    ],
    'checkall' => [
        'Alle auswählen',
        'Check all',
    ],
    'grouptitle' => [
        'Gruppentitel',
        'Group title',
    ],
    'membercount' => [
        'Anzahl von Mitgliedern',
        'Number of members',
    ],
    'nogroupsfound' => [
        'Keine Gruppen gefunden',
        'No groups found',
    ],
    'make_it_yours' => [
        'Machen Sie es zu Ihrem Eigenen',
        'Make it yours',
    ],

    // === Export/import.
    'import' => [
        'Import SCORM-Datei',
        'Import SCORM-File',
    ],
    'import_short' => [
        'Import',
        'Import',
    ],
    'explainexport' => [
        '<span class=\'block_eportfolio_center\'><span class=\'block_eportfolio_bold\'>Export:</span> Hier können Sie Ihr ePortfolio exportieren</span>',
        'Export your portfolio here.',
    ],
    'createexport' => [
        'SCORM-Datei erstellen',
        'Create SCORM-File',
    ],
    'createexportxapi' => [
        'XAPI-Datei erstellen',
        'Create XAPI-File',
    ],
    'clicktodownloadscorm' => [
        'Drücken Sie den folgenden Button, um die SCORM-Datei herunterzuladen:',
        'Press button to download the SCORM file:',
    ],
    'add_directory_structure' => [
        'Mit Unterverzeichnissen exportieren',
        'Add directory-structure',
    ],
    'download' => [
        'Herunterladen',
        'Download',
    ],
    'endedit' => [
        'Bearbeiten beenden',
        'End editing',
    ],
    'change' => [
        'Ändern',
        'Change',
    ],
    'explainpersonal' => [
        '<span class=\'block_eportfolio_bold\'>Persönliche Informationen</span>',
        'Personal information',
    ],
    'personal' => [
        'Informationen',
        'Information',
    ],
    'descriptionsaved' => [
        'Beschreibung gespeichert',
        'description saved',
    ],
    'course' => [
        'Kurs',
        'Course',
    ],
    'importexport' => [
        'Import/Export',
        'Import/Export',
    ],
    'explainimport' => [
        'Hier können Sie SCORM-Dateien ins Portfolio importieren. Wenn Marker gefunden werden, die darauf hinweisen, dass diese SCORM-Datei zuvor aus dem Portfolio-Modul exportiert wurde, so wird versucht, die Struktur entsprechend zu importieren.',
        'Here you can import a SCORM-File into the portfolio. If markers from previous exports are found the import tries to import the data in the existing filestructure.',
    ],
    'makeimport' => [
        'Import',
        'Import',
    ],
    'add_this_file' => [
        'Diese Datei hinzufügen',
        'add this file',
    ],
    'bookmarksall' => [
        'Alle Einträge',
        'All Items',
    ],
    'bookmarkslinks' => [
        'Links',
        'Links',
    ],
    'bookmarksfiles' => [
        'Dateien',
        'Files',
    ],
    'bookmarksnotes' => [
        'Notizen',
        'Notes',
    ],
    'noguestpost' => [
        'Gäste haben hier keinen Zugriff!',
        'Guests don\'t have access here!',
    ],
    'comments' => [
        'Kommentare',
        'Comments',
    ],
    'addcomment' => [
        'Kommentar hinzufügen',
        'Add comment',
    ],
    'editcomment' => [
        'Kommentar bearbeiten',
        'Edit comment',
    ],
    'savecommentchanges' => [
        'Änderungen speichern',
        'Save changes',
    ],
    'externcomment' => [
        'Kommentare mitver&ouml;ffentlichen',
        'Share comments in external portfolio',
    ],
    'itemgrading' => [
        'Beurteilung',
        'Grading',
    ],
    'gradeitem' => [
        'Abgabe beurteilen',
        'Grade the item',
    ],
    'submititem' => [
        'Abgeben',
        'Submit',
    ],
    'saveitem' => [
        'Speichern',
        'Save and close',
    ],
    'saveandkeepediting' => [
        'Speichern und weiter bearbeiten',
        'Save and keep editing',
    ],
    'saveitemandnotify' => [
        'Speichern und Benachrichtigung senden',
        'Save and notify',
    ],
    'contentaftersave' => [
        'Speichern Sie die Seite. Anschließend können Sie unter Inhalt Dateien hinzufügen.',
        'Save the page, then add files under Content.',
    ],
    'disableditemwriteapi' => [
        'Dieser alte Schreibdienst für Einträge ist deaktiviert. Verwenden Sie die strukturierte Inhaltsoberfläche.',
        'This legacy item write service is disabled. Use the structured content interface.',
    ],
    // === Notes.
    'deletenoteconfirm' => [
        'Möchten Sie diese Notiz wirklich löschen?',
        'Do you really want to delete this note?',
    ],
    'deletelinkconfirm' => [
        'Möchten Sie diesen Link wirklich löschen?',
        'Do you really want to delete this link?',
    ],
    'deletefileconfirm' => [
        'Möchten Sie diese Datei wirklich löschen?',
        'Do you really want to delete this file?',
    ],

    // === Different.
    'couldninsertcomment' => [
        'Kommentar konnte nicht eingefügt werden!',
        'Couldn\'t insert comment!',
    ],
    'importedcommentsstart' => [
        'Importierte Kommentare:<br /><br />',
        'Imported comments:<br /><br />',
    ],
    'importedcommentsend' => [
        'Ende importierte Kommentare',
        'End of imported comments',
    ],
    'filetypenotdetected' => [
        'Filetyp von $a->filename ($a->title) konnte nicht ermittelt werden. Datei wurde nicht importiert!',
        'Filetype of $a->filename ($a->title) could not be detected. File not imported!',
    ],
    'linkedfilenotfound' => [
        'Datei $a->filename in $a->url ($a->title) wurde nicht gefunden. Datei wurde nicht importiert!',
        'File $a->filename in $a->url ($a->title) was not found. File not imported!',
    ],
    'couldntinsert' => [
        '$a konnte nicht in die Datenbank eingefügt werden',
        'Couldn\'t insert $a into database',
    ],
    'couldntcreatedirectory' => [
        'Verzeichnis konnte nicht erstellt werden',
        'Couldn\'t create directory',
    ],
    'couldntcopyfile' => [
        'Konnte Datei $a nicht kopieren! Datei wurde nicht importiert!',
        'Couldn\'t copy file for $a! File not imported.',
    ],
    'success' => [
        'Datei erfolgreich importiert',
        'File imported successful',
    ],
    'couldntinsertcategory' => [
        'Kategorie konnte nicht eingefügt werden!',
        'Could not insert category!',
    ],
    'couldntupdatecategory' => [
        'Kategorie konnte nicht aktualisiert werden!',
        'Could not update category!',
    ],
    'couldntextractscormfile' => [
        'SCORM-Datei konnte nicht extrahiert werden!',
        'Couldn\'t extract SCORM-file!',
    ],
    'couldntcreatetempdir' => [
        'Temporäres Verzeichnis konnte nicht erstellt werden!',
        'Couldn\'t create temporary directory!',
    ],
    'scormhastobezip' => [
        'SCORM-Datei muss im ZIP-Format vorliegen!',
        'SCORM-File has to be a .zip-File',
    ],
    'uploadfailed' => [
        'Upload nicht erfolgreich!',
        'Upload failed.',
    ],
    'couldntupdatedesc' => [
        'Beschreibung konnte nicht aktualisiert werden!',
        'Could not update your description!',
    ],
    'couldntinsertdesc' => [
        'Beschreibung konnte nicht eingefügt werden!',
        'Could not insert the description!',
    ],
    'exportcomment' => [
        'Dies ist eine exportierte Datei von Exabis ePortfolio. Bitte entfernen Sie die Kommentare nicht, da sie sonst nicht mehr mitimportiert werden können!',
        'This is an exported file from Exabis ePortfolio. Please do not remove the comments, they are needed for the import!',
    ],
    'comment' => [
        'Kommentar',
        'Comment',
    ],
    'commentshouldnotbeempty' => [
        'Der Kommentar darf nicht leer sein.',
        'You have to enter a comment.',
    ],
    'title' => [
        'Titel',
        'Title',
    ],
    'titlenotemtpy' => [
        'Der Titel darf nicht leer sein.',
        'You have to enter a title.',
    ],
    'intro' => [
        'Inhalt',
        'Content',
    ],
    'shortdescription' => [
        'Kurzbeschreibung',
        'Short description',
    ],
    'project_description' => [
        'Der Grund hinter diesem Projekt',
        'The why behind this project',
    ],
    'project_process' => [
        'Umsetzung des Projekts',
        'Making it happen',
    ],
    'project_result' => [
        'Ergebnisse und Erkenntnisse',
        'Results and learnings',
    ],
    'intronotempty' => [
        'Der Inhalt darf nicht leer sein.',
        'You have to enter a content.',
    ],
    'link' => [
        'Link',
        'Link',
    ],
    'mixed' => [
        'Seiten',
        'Pages',
    ],
    'add_mixed' => [
        'Neue Seiten',
        'Add new page',
    ],
    'categorynotempty' => [
        'Es muss eine Kategorie ausgew&auml;hlt sein.',
        'You have to choose a category.',
    ],
    'urlnotempty' => [
        'Die URL darf nicht leer sein.',
        'You have to enter an URL.',
    ],
    'selectall' => [
        'Alle markieren',
        'Select All',
    ],
    'deselectall' => [
        'Alle Markierungen l&ouml;schen',
        'Deselect All',
    ],
    'internalaccess' => [
        'Interner Zugriff',
        'Internal Access',
    ],
    'externalaccess' => [
        'Externer Zugriff',
        'External Access',
    ],
    'loginasmode' => [
        'Wenn Sie als andere Person angemeldet sind, haben Sie keinen Zugriff auf Portfolios.',
        'You can\'t access portfolios in \'Login As\'-Mode.',
    ],
    'badsessionkey' => [
        'Session nicht mehr gültig',
        'Bad Session Key',
    ],
    'invalidinstance' => [
        'Ungültige Instanz',
        'That\'s an invalid instance',
    ],
    'invalidcourseid' => [
        'Ungültige Kurs-ID',
        'That\'s an invalid course id',
    ],
    'wronglinkid' => [
        'Falsche Link-ID',
        'Wrong link id',
    ],
    'incorrectlinksid' => [
        'Falsche Links-Post Id',
        'Incorrect links post id',
    ],
    'incorrectnoteid' => [
        'Falsche Notiz-ID',
        'Incorrect note id',
    ],
    'unknownaction' => [
        'Unbekannte Aktion',
        'Unknown action',
    ],
    'filenotfound' => [
        'Datei nicht gefunden',
        'File not found',
    ],
    'wrongfileid' => [
        'Falsche Datei-ID',
        'Wrong file id',
    ],
    'wrongfilepostid' => [
        'Falsche Datei-Post-ID',
        'Wrong file id',
    ],
    'wrongnoteid' => [
        'Falsche Notiz-ID',
        'Wrong note id',
    ],
    'wrongnotepostid' => [
        'Falsche Notiz-Post Id',
        'Wrong note postbid',
    ],
    'bookmarknotfound' => [
        'Lesezeichen nicht gefunden',
        'Bookmark not found',
    ],
    'commentnotfound' => [
        'Kommentar nicht gefunden',
        'Comment not found',
    ],
    'updateposterror' => [
        'Posting konnte in Datenbank nicht aktualisiert werden',
        'There was an error updating this post in the database',
    ],
    'deleteposterror' => [
        'Fehler beim L&ouml;schen des Postings',
        'Error occured while deleting post',
    ],
    'addposterror' => [
        'Posting konnte in Datenbank nicht hinzugefügt werden',
        'There was an error adding this post in the database',
    ],
    'invalidassignmentid' => [
        'Falsche Abgabe-Id',
        'Invalid assignment id',
    ],
    'invalidfileatthisassignment' => [
        'Datei existiert nicht zu dieser Abgabe!',
        'File does not exist at this assignment!',
    ],
    'publishedportfolios' => [
        'Veröffentlichte Sammelmappen',
        'Published Collections',
    ],
    'viewcategories' => [
        'Kategorien verwalten',
        'manage categories',
    ],
    'updownarrow' => [
        'Pfeil nach oben/nach unten',
        'updown arrow',
    ],
    'comment_delete_confirmation' => [
        'Möchten Sie diesen Kommentar wirklich löschen?',
        'Do you really want to delete this comment?',
    ],

    // Shared portfolios.
    'nocoursetogether' => [
        'Kein Kurs',
        'No Course',
    ],
    'nothingshared' => [
        'Kein freigegebenen ePortfolios gefunden',
        'Nobody is sharing a portfolio with you',
    ],
    'nothingsharedwithme' => [
        'Es wurde nichts mit Ihnen geteilt',
        'Nothing is shared with you',
    ],
    'nothingsharedbyme' => [
        'Sie haben nichts geteilt',
        'You haven\'t shared anything',
    ],

    // === Errors.
    'nouserforid' => [
        'Nutzer/in nicht gefunden (ID unbekannt)',
        'User not found (id unknown)',
    ],
    'nouserforaccess' => [
        'Nutzer/in nicht gefunden (Zugriffscode unbekannt)',
        'User not found (access-code unknown)',
    ],

    // === Export.
    'export' => [
        'Export SCORM-Datei',
        'Export SCORM-File',
    ],
    'export_short' => [
        'Export',
        'Export',
    ],
    'exportepx' => [
        'Export EPX-Datei',
        'Export EPX-File',
    ],
    'createepxexport' => [
        'EPX-Datei erstellen',
        'Create EPX-File',
    ],
    'exportviewselect' => [
        'Um alle Einträge einer bestimmten Sammelmappe zu exportieren, wählen Sie diese bitte hier aus.',
        'To export all items of a specific collection, please select it here',
    ],
    'export_directory' => [
        'Ordnerstruktur exportieren',
        'Export Directory-structure',
    ],
    'createexport_directory' => [
        'Ordnerstruktur erstellen',
        'Create Directory-structure',
    ],

    // === Stuff.
    'type' => [
        'Typ',
        'Type',
    ],
    'share' => [
        'Teilen',
        'Share',
    ],
    'explainingall' => [
        'Alle Einträge im Portfolio',
        'All Items in your portfolio',
    ],
    'share_to_other_users' => [
        'Nutzer/innen suchen',
        'Search Users',
    ],
    'other_users_course' => [
        'Nutzer/innen, die nicht in meinen Kursen sind',
        'Users not in my courses',
    ],
    'other_groups_course' => [
        'Andere Kurse',
        'Other courses',
    ],

    // === Item sorting.
    'userdefinedsort' => [
        'Eigene Sortierung vornehmen',
        'Define your own search',
    ],
    'movetop' => [
        'An erste Stelle',
        'Move top',
    ],
    'movebottom' => [
        'An letzte Stelle',
        'Move bottom',
    ],

    // === Views.
    'view' => [
        'Sammelmappe',
        'Collection',
    ],
    'views' => [
        'Meine Sammelmappen',
        'My Collections',
    ],
    'explainingviews' => [
        'Sammelmappen verwalten',
        'Manage your collections.',
    ],
    'noviews' => [
        'Legen Sie bitte eine Sammelmappe an',
        'Please create a new Collection',
    ],
    'viewnotfound' => [
        'Die Sammelmappe ist für die Person nicht einsehbar / Keine Zugriffsberechtigung.',
        'Collection not found',
    ],
    'newview' => [
        'Neue Sammelmappe erstellen',
        'Add Collection',
    ],
    'viewinformation' => [
        'Informationen zur Sammelmappe',
        'Collection Information',
    ],
    'viewdescription' => [
        'Beschreibung',
        'description',
    ],
    'viewdesign' => [
        'Sammelmappen-Darstellung',
        'Collection Design',
    ],
    'viewitems' => [
        'Ihre Seiten',
        'Your Pages',
    ],
    'viewitem' => [
        'Seite',
        'Page',
    ],
    'view_specialitems' => [
        'Spezielle Seiten',
        'Special Pages',
    ],
    'view_specialitem_headline' => [
        'Kopfzeile',
        'Headline',
    ],
    'view_specialitem_personal' => [
        'Persönliche Information',
        'Personal information',
    ],
    'view_specialitem_text' => [
        'Text',
        'Text',
    ],
    'view_specialitem_text_help' => [
        'Der Block mit individuellem Text. Sie können den Text nach Belieben formatieren.',
        'The block with custom text. You can format the text as you need',
    ],
    'view_specialitem_media' => [
        'Medieneintrag',
        'Media',
    ],
    'view_specialitem_badge' => [
        'Badge',
        'Badge',
    ],
    'view_specialitem_headline_defaulttext' => [
        'Kopfzeile hier eingeben',
        'Enter Headline Here',
    ],
    'view_specialitem_text_defaulttext' => [
        'Text hier eingeben',
        'Enter Text Here',
    ],
    'view_sharing' => [
        'Ver&ouml;ffentlichen',
        'Sharing',
    ],
    'viewand' => [
        'und',
        'and',
    ],
    'view_sharing_noaccess' => [
        'Kein Zugriff',
        'No Access',
    ],
    'show' => [
        'Anzeigen',
        'Show',
    ],
    'thiscourse' => [
        'Aktueller Kurs',
        'This course',
    ],
    'othercourses' => [
        'Andere Kurse',
        'other courses',
    ],
    'autofillview' => [
        'Alle bestehenden Seiten in diese Sammelmappe einfügen',
        'Automatically add all available pages to this collection',
    ],
    'sharetoteacher' => [
        'Sofort mit allen Kurs-Trainer/innen teilen',
        'Share to all teachers in this course',
    ],
    'createpage' => [
        'Ziehen Sie die Elemente in das Feld darunter, um Ihren Inhalt zu erstellen.',
        'Drag and drop content blocks from the tabs below to create your collection.',
    ],
    'chooselayout' => [
        'Wählen Sie ein Layout für Ihre Sammelmappe.',
        'Select how you would like the columns in your collection to be laid out.',
    ],
    'viewtitle' => [
        'Titel und Beschreibung',
        'Title and description',
    ],
    'viewcontent' => [
        'Inhalt',
        'Content',
    ],
    'viewlayout' => [
        'Layout',
        'Layout',
    ],
    'edit_view_template' => [
        'Vorlage bearbeiten',
        'Edit template',
    ],
    'save_view_template' => [
        'Vorlage speichern',
        'Save template',
    ],
    'apply_view_template_block' => [
        'Baustein übernehmen',
        'Apply block',
    ],
    'view_template_content_instructions' => [
        'Erstellen Sie den Inhalt mit Überschriften und formatiertem Text. Übernehmen Sie die Änderungen an den Bausteinen und speichern Sie dann die Vorlage.',
        'Create the starting content with headings and formatted text. Apply block changes, then save the template.',
    ],
    'view_template_files_unsupported' => [
        'Hochgeladene Bilder und Dateien werden in Vorlagen noch nicht unterstützt.',
        'Uploaded images and files are not supported in templates yet.',
    ],
    'viewshare' => [
        'Teilen',
        'Share',
    ],
    'viewlayoutgroup1' => [
        '1 Spalte',
        '1 column',
    ],
    'viewlayoutgroup2' => [
        '2 Spalten',
        '2 columns',
    ],
    'viewlayoutgroup3' => [
        '3 Spalten',
        '3 columns',
    ],
    'viewlayoutgroup4' => [
        '4 Spalten',
        '4 columns',
    ],
    'viewlayoutgroup5' => [
        '5 Spalten',
        '5 columns',
    ],
    'viewlayout1' => [
        'Gleiche Breite',
        'Equal widths',
    ],
    'viewlayout2' => [
        'Gleiche Breite',
        'Equal widths',
    ],
    'viewlayout3' => [
        'Linke Spalte breiter',
        'Larger left column',
    ],
    'viewlayout4' => [
        'Rechte Spalte breiter',
        'Larger right column',
    ],
    'viewlayout5' => [
        'Gleiche Breite',
        'Equal widths',
    ],
    'viewlayout6' => [
        'Mittlere Spalte breiter',
        'Larger centre column',
    ],
    'viewlayout7' => [
        'Mittlere Spalte viel breiter',
        'Much larger centre column',
    ],
    'viewlayout8' => [
        'Gleiche Breite',
        'Equal widths',
    ],
    'viewlayout9' => [
        'Mittlere Spalte breiter',
        'Larger centre columns',
    ],
    'viewlayout10' => [
        'Gleiche Breite',
        'Equal widths',
    ],
    'personalinformation' => [
        'Persönliche Informationen',
        'Personal Information',
    ],
    'personalinformation_help' => [
        'Der Block mit Ihren persönlichen Daten wie Name und E-Mail-Adresse.<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>Profil anzeigen</a>',
        'The block with your personal data, like: name, email.<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your profile</a>',
    ],
    'cvinformation' => [
        'Lebenslauf Information',
        'CV Information',
    ],
    'cvinformation_help' => [
        'Der Block mit Ihren Lebenslaufdaten aus Exabis ePortfolio, wie: Ausbildung, Beschäftigung usw.<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>Lebenslauf anzeigen</a>',
        'The block with your exabis ePortfolio CV data, like: education, employment, e.t.c.<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your CV</a>',
    ],
    'cvgroup' => [
        'Lebenslauf',
        'CV',
    ],
    'headertext' => [
        'Kopfzeile',
        'Headertext',
    ],
    'headertext_help' => [
        'Der einfache Block zum Hinzufügen einer einzigen Überschriftzeile',
        'The simple block for adding only header line',
    ],
    'item' => [
        'Seite',
        'Page',
    ],
    'items' => [
        'Seiten',
        'My Pages',
    ],
    'items_help' => [
        'Der Block mit Ihren Seiten<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>Ihre Seiten anzeigen</a>',
        'The block with your pages<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your pages</a>',
    ],
    'media' => [
        'Medieneintrag',
        'Media',
    ],
    'media_help' => [
        'Der Block mit eingebetteten Mediendaten von Quellen wie: YouTube, Vimeo, SlideShare usw.',
        'The block with embeded media data, from source like: Youtube, Vimeo, SlideShare, e.t.c.',
    ],
    'fieldstoshow' => [
        'Anzuzeigende Felder',
        'Fields to show',
    ],
    'listofartefacts' => [
        'Liste von Seiten',
        'List of Pages',
    ],
    'listofbadges' => [
        'Liste von Badges',
        'List of Badges',
    ],
    'addButton' => [
        'Hinzufügen',
        'Add',
    ],
    'saveButton' => [
        'Speichern',
        'Save',
    ],
    'saveViewShareSettingsButton' => [
        'Sammelmappe teilen',
        'Share collection',
    ],
    'saveViewButton' => [
        'Sammelmappe speichern',
        'Save collection',
    ],
    'saveAndNotifyButton' => [
        'Sammelmappe speichern und Benachrichtigungen senden',
        'Save collection and send notifications',
    ],
    'cancelButton' => [
        'Abbrechen',
        'Cancel',
    ],
    'blocktitle2' => [
        'Blocktitel',
        'Block title',
    ],
    'blockcontent' => [
        'Blockinhalt',
        'Block content',
    ],
    'firstname' => [
        'Vorname',
        'First name',
    ],
    'lastname' => [
        'Nachname',
        'Last name',
    ],
    'profilepicture' => [
        'Profilbild',
        'Profile picture',
    ],
    'nopicture' => [
        'kein Bild',
        'no picture',
    ],
    'noprofilepicture' => [
        'kein Bild verfügbar',
        'no profile picture available',
    ],
    'mailadress' => [
        'E-Mail-Adresse',
        'Email adress',
    ],
    'nomail' => [
        'keine E-Mail-Adresse',
        'no email',
    ],
    'noemails' => [
        'keine E-Mail-Adresse vorhanden',
        'no email adress available',
    ],
    'aboutme' => [
        'Über mich',
        'About me',
    ],
    'aboutme_description' => [
        'Vordefiniert durch Lebenslaufinformationen, kann jedoch für jeden Block bearbeitet werden.',
        'Predefined by CV information, but can be editabled for every block',
    ],
    'notify' => [
        'Benachrichtigen',
        'notify',
    ],
    'sharejs' => [
        'teilen',
        'share',
    ],
    'mediacontent' => [
        'URL oder eingebetteter Code*',
        'URL or embed code *',
    ],
    'height' => [
        'Höhe',
        'Height',
    ],
    'width' => [
        'Breite',
        'Width',
    ],
    'media_allowed_notes' => [
        'URLs der folgenden Seiten sind erlaubt:',
        'URLs from the following sites are allowed:',
    ],
    'filterByTag' => [
        'Tag zum Filtern verwenden',
        'Filter by tag',
    ],
    'tagarea_block_exaportitem' => [
        'Meine Seiten',
        'My Pages',
    ],
    'searchByTitle' => [
        'Suchen',
        'Search',
    ],
    'clearAllFilers' => [
        'Alle Filter zurücksetzen',
        'Clear all filters',
    ],
    'clear_category_filter' => [
        'Kategoriefilter zurücksetzen',
        'Clear category filter',
    ],
    'filter_no_category' => [
        'Keine Kategorie',
        'No category',
    ],
    'show_items_from_subcategories' => [
        'Einträge aus Unterkategorien anzeigen',
        'Show items from subcategories',
    ],
    'show_items_from_other_users' => [
        'Einträge von anderen Nutzer/innen in Ihren geteilten Kategorien anzeigen',
        'Show items from other users in your shared categories',
    ],
    'page_owner' => [
        'Seiteninhaber/in: {$a}',
        'Page owner: {$a}',
    ],
    'show_items_from_other_users_help' => [
        'Aktivieren Sie <strong>„Einträge von anderen Nutzer/innen in Ihren geteilten Kategorien anzeigen“</strong>, um Einträge zu sehen, die andere Personen zu Ihren geteilten Kategorien hinzugefügt haben, zum Beispiel Dokumente von Ihren Kursleitenden. Ist das Kästchen deaktiviert, zeigt Ihr Portfolio nur Ihre eigenen Einträge. Ihre Auswahl wird gespeichert.',
        'Tick <strong>“Show items from other users in your shared categories”</strong> to see items that other people added to your shared categories, such as documents from your trainer. When the box is unticked, My Portfolio shows only your own items. Your choice is saved.',
    ],
    'sharedcategoryitemstour_name' => [
        'Exaport: Mein Portfolio',
        'Exaport: My Portfolio',
    ],
    'sharedcategoryitemstour_description' => [
        'Erklärt, wie Sie Einträge von anderen Personen anzeigen und was Sie in Ihrem Portfolio erstellen können.',
        'Explains how to show items added by others and what you can create in My Portfolio.',
    ],
    'sharedcategoryitemstour_title' => [
        'Einträge von anderen Personen',
        'Items added by others',
    ],
    'portfolio_create_tour_open_menu' => [
        'Klicken Sie auf <strong>„{$a}“</strong>, um die verfügbaren Optionen zu sehen.',
        'Click <strong>“{$a}”</strong> to see what you can create.',
    ],
    'portfolio_create_tour_options' => [
        'Was Sie erstellen können',
        'What you can create',
    ],
    'portfolio_create_tour_page' => [
        'Beginnen Sie mit einer leeren Seite für Texte, Links und Dateien.',
        'Start a blank Page for text, links and files.',
    ],
    'portfolio_create_tour_upload' => [
        'Erstellen Sie eine Seite mit der hochgeladenen Datei. Der Dateiname wird als Seitentitel übernommen und kann geändert werden.',
        'Start a Page with the uploaded file attached and its filename as the editable Page title.',
    ],
    'portfolio_create_tour_category' => [
        'Ordnen Sie zusammengehörige Seiten und Sammelmappen in Ihrem Portfolio.',
        'Group related Pages and Collections in your Portfolio.',
    ],
    'portfolio_create_tour_collection' => [
        'Stellen Sie mehrere Seiten zu einer Präsentation zusammen, die Sie teilen können.',
        'Put several Pages together into a presentation you can share.',
    ],
    'layout_mode_folder' => [
        'Hierarchisch',
        'Hierarchical',
    ],
    'layout_mode_flat' => [
        'Flach',
        'Flat',
    ],
    'searchcategory' => [
        'Kategorie suchen...',
        'Search Category...',
    ],
    'edit_category' => [
        'Kategorie bearbeiten',
        'Edit category',
    ],
    'add_view_entry' => [
        'Sammelmappe',
        'Collection',
    ],
    'filter_entry_type' => [
        'Anzeigen',
        'Show',
    ],
    'filter_entry_type_all' => [
        'Alle (Seiten & Sammelmappen)',
        'All (pages & collections)',
    ],
    'filter_entry_type_items' => [
        'Nur Seiten',
        'Pages only',
    ],
    'filter_entry_type_views' => [
        'Nur Sammelmappen',
        'Collections only',
    ],
    'share_filter_all_types' => [
        'Alle Typen',
        'All types',
    ],
    'share_filter_collections' => [
        'Sammelmappen',
        'Collections',
    ],
    'share_filter_updated' => [
        'Zuletzt aktualisiert',
        'Last updated',
    ],
    'share_filter_no_matches' => [
        'Keine passenden Ergebnisse',
        'No matching results',
    ],
    'share_filter_search_titles' => [
        'Titel suchen',
        'Search titles',
    ],
    'share_filter_shared_by' => [
        'Geteilt von',
        'Shared by',
    ],
    'share_filter_search_user' => [
        'Benutzer suchen...',
        'Search User...',
    ],
    'share_filter_clear_users' => [
        'Benutzerfilter zurücksetzen',
        'Clear user filter',
    ],
    'share_filter_group_by_sender' => [
        'Nach Person gruppieren',
        'Group by sender',
    ],
    'share_filter_category_course' => [
        'Kurs zuerst anzeigen',
        'Show course first',
    ],
    'share_filter_collection_course' => [
        'Personen aus diesem Kurs zuerst anzeigen',
        'Show senders from this course first',
    ],
    'share_filter_no_course_priority' => [
        'Keine Kurspriorität',
        'No course priority',
    ],
    'share_course_unspecified' => [
        'Kein Kurs angegeben',
        'No course specified',
    ],
    'sharedwith' => [
        'Geteilt mit',
        'Shared with',
    ],
    'sharedwithotherusers' => [
        'Intern mit anderen Nutzer/innen geteilt',
        'Shared internally with other users',
    ],
    'sharedwith_user_cnt' => [
        'Mit {$a} Nutzer/innen geteilt',
        'Shared with {$a} users',
    ],
    'sharedwith_onlyme' => [
        'Nur mit mir geteilt',
        'Shared only with me',
    ],
    'sharedwith_shareall' => [
        'Mit allen Nutzer/innen geteilt',
        'Shared with all users',
    ],
    'sharedwith_shareexternal' => [
        'Externer Link',
        'External link',
    ],
    'sharedexternalcategory' => [
        'Extern geteilt',
        'Shared externally',
    ],
    'sharedwith_group' => [
        'Mit ausgewählten Gruppen geteilt',
        'Shared with selected groups',
    ],
    'sharedwith_group_cnt' => [
        'Mit {$a} Gruppe geteilt',
        'Shared with {$a} groups',
    ],
    'share_tooltip_users' => [
        'Intern mit den folgenden Nutzer/innen geteilt: {$a}',
        'Shared internally with the following users: {$a}',
    ],
    'share_tooltip_groups' => [
        'Intern mit den folgenden Gruppen geteilt: {$a}',
        'Shared internally with the following groups: {$a}',
    ],
    'share_tooltip_all' => [
        'Intern mit allen Nutzer/innen geteilt.',
        'Shared internally with all users.',
    ],
    'share_tooltip_external' => [
        'Extern via URL geteilt.',
        'Shared externally via URL.',
    ],
    'share_tooltip_emails' => [
        'Über individuelle E-Mail-Links geteilt.',
        'Shared through individual email links.',
    ],
    'share_summary_none' => [
        'Nicht geteilt',
        'Not shared',
    ],
    'share_summary_all' => [
        'Intern: alle Nutzer/innen',
        'Internal: all users',
    ],
    'share_summary_groups' => [
        'Intern: ausgewählte Gruppen',
        'Internal: selected groups',
    ],
    'share_summary_users' => [
        'Intern: ausgewählte Nutzer/innen',
        'Internal: selected users',
    ],
    'share_summary_external' => [
        'Externer Link',
        'External link',
    ],
    'share_summary_emails' => [
        'E-Mail-Empfänger/innen',
        'Email recipients',
    ],

    // === Copy to course.
    'filecopiedtocourse' => [
        'Datei wurde in den Kurs $a->coursename unter dem Namen $a->filename kopiert',
        'File copied to course $a->coursename under the name of $a->filename',
    ],
    'copyitemtocourse' => [
        'In Kurs kopieren',
        'Copy to course',
    ],
    'desp_language' => [
        'Desp Sprache',
        'Desp Language',
    ],
    'cofigureblock' => [
        'Konfigurationsblock',
        'Configure Block',
    ],
    'selectitems' => [
        'Elemente auswählen',
        'Select items',
    ],
    'configureblock_text' => [
        'Text',
        'Choose text',
    ],
    'configureblock_headline' => [
        'Konfiguration der Kopfzeile',
        'Choose headline',
    ],
    'configureblock_item' => [
        'Auswahl der Seiten',
        'Choose pages',
    ],
    'configureblock_media' => [
        'Medieneintrag',
        'Choose media',
    ],
    'configureblock_personal_information' => [
        'Pers&ouml;nliche Information',
        'Choose personal info',
    ],
    'configureblock_cv_information' => [
        'Lebenslauf Information',
        'Choose cv info',
    ],
    'configureblock_badge' => [
        'Badges auswählen',
        'Choose Badges',
    ],
    'cofigureblock_cvinfo_education_history' => [
        'Bildungs-Karriere',
        'Education history',
    ],
    'cofigureblock_cvinfo_employment_history' => [
        'Bildungs-Karriere',
        'Employment history',
    ],
    'cofigureblock_cvinfo_certif' => [
        'Zertifikate, Akkreditierungen, Auszeichnungen',
        'Certifications, accreditations and awards',
    ],
    'cofigureblock_cvinfo_public' => [
        'Bücher und Publikationen',
        'Books and publications',
    ],
    'cofigureblock_cvinfo_mbrship' => [
        'Mitgliedschaften',
        'Memberships',
    ],
    'cofigureblock_cvinfo_goals' => [
        'Meine Ziele',
        'My goals',
    ],
    'cofigureblock_cvinfo_skills' => [
        'Meine Kompetenzen',
        'My skills',
    ],
    'cofigureblock_cvinfo_interests' => [
        'Interessen',
        'Interests',
    ],
    'in' => [
        'at',
        'at',
    ],
    'cofigureblock_cvinfo_withfiles' => [
        'mit Anhängen publizieren',
        'With attached files',
    ],
    'configureblock_cvinfo_group_by_category' => [
        'Lebenslaufelemente in Kategorien anzeigen',
        'Display CV elements in categories',
    ],

    // === Desp.
    'back_to_desp' => [
        'zurück zum d-ESP',
        'back to language portfolio',
    ],
    'desp_pluginname' => [
        'Dossier',
        'Dossier',
    ],
    'steckbrief' => [
        'Steckbrief',
        'Profile',
    ],
    'desp_categories' => [
        '
    Erzählungen, Rollenspielszenen, Gedichte, Collagen
    Lebenslauf
    Berichte über Theateraufführungen, Ausstellungen
    Berichte über Projekte, Projektreflexionen
    Audio- und Videoclips
    Begegnungen durch Reisen in andere Länder
    Überlegungen zu Ihrem Sprachenlernen
    Zeugnisse
    Zertifikate
    Bestätigungen
    Hören
    Einzelarbeit
    Partnerarbeit
    Gruppenarbeit
    Lesen
    Einzelarbeit
     - Partnerarbeit
     - Gruppenarbeit
    An Gesprächen teilnehmen
     - Einzelarbeit
     - Partnerarbeit
     - Gruppenarbeit
    Zusammenhängend sprechen
     - Einzelarbeit
     - Partnerarbeit
     - Gruppenarbeit
    Schreiben
     - Einzelarbeit
     - Gruppenarbeit
     - Partnerarbeit
',
        '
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
',
    ],

    // === Config.
    'config_feature_copy_to_course' => [
        'Teilnehmer/innen dürfen Dateien in den Kurs kopieren',
        'Allow students to copy ePortfolio files to their courses',
    ],
    'competenceinteraction' => [
        'Interaktion mit Block Exabis Competence Grid, falls dieser installiert ist, zulassen.',
        'Allow interaction with block Exabis Competence Grid, in case it is installed',
    ],
    'opencomps' => [
        'Kompetenzen auswählen',
        'Choose your competences',
    ],
    'selectcomps' => [
        'Wählen Sie hier die Kompetenzen, die zu Ihrem Upload passen!',
        'Choose competences associated with your upload!',
    ],
    'competences_old_version' => [
        'Auf diesem Moodle ist eine alte Version von Exabis Competences installiert. Diese wird von Exabis Eportfolio nicht mehr unterstützt.',
        'An outdated version of Exabis Competences that is no longer supported by Exabis Eportfolio is installed on this moodle.',
    ],
    'expandcomps' => [
        'Alle &ouml;ffnen',
        'Expand all',
    ],
    'contactcomps' => [
        'Alle schlie&szlig;en',
        'Contract all',
    ],
    'studentcomps' => [
        'Hier können Sie einschätzen, ob folgende Kompetenzen durch Ihre Seite erreicht wurden.',
        'Here you can self-assess whether you have acquired the competency with your page.',
    ],
    'teachercomps' => [
        'Hier können Sie beurteilen, ob die Teilnehmer/innen folgende Kompetenzen durch Seiten erreicht haben.',
        'Here you can assess whether your students have acquired the competency with this page.',
    ],
    'competences' => [
        'Kompetenzen',
        'competences',
    ],
    'desp_einleitung' => [
        'Hier ist nun meine Sammelmappe, mein Dossier. Hier kann ich anderen zeigen, was ich alles gemacht habe. Ich kann genau sehen, wie viel ich schon gelernt habe.',
        'Here is your portfolio. You can show others what you have accomplished by yourself.',
    ],
    'settings_interaktion_exacomp_head' => [
        'Verknüpfung von Exabis ePortfolio und Exabis Kompetenzraster aktivieren',
        'Interaction exabis ePortfolio - Exabis Competence Grid',
    ],
    'settings_interaktion_exacomp_body' => [
        'Interaktion mit Block Exabis Competence Grid, falls dieser installiert ist, zulassen.',
        'Interaction with block Exabis Competence Grid, in case it is installed',
    ],
    'settings_allow_loginas_head' => [
        '"Anmelden als" erlauben',
        'Allow "login as"',
    ],
    'settings_allow_loginas_head_alternative' => [
        '"Anmelden als" erlauben',
        'Allow "login as"',
    ],
    'settings_allow_loginas_body' => [
        '',
        '',
    ],
    'settings_create_desp_categories_head' => [
        'Create Desp Categories',
        'Create Desp Categories',
    ],
    'settings_create_desp_categories_body' => [
        '',
        '',
    ],
    'settings_disable_shareall_head' => [
        'Freigabe an „Alle mit einem Nutzerkonto“ deaktivieren',
        'Disable sharing with all users',
    ],
    'settings_disable_shareall_body' => [
        'Blendet „Alle mit einem Nutzerkonto“ für Kategorien, Einträge und Sammelmappen aus und deaktiviert den Zugriff über diese Zielgruppe. Vorhandene Freigaben bleiben gespeichert und werden nach erneutem Aktivieren wieder wirksam, sofern die Zielgruppe nicht geändert oder entfernt wurde. Das Speichern eines Freigabeformulars bei deaktivierter Freigabe an alle kann die Zielgruppe ändern. <a href="{$a}">Hier klicken, um vorhandene Freigaben an alle zu entfernen.</a>',
        'Hide the "Everyone with an account" audience for categories, items and collections and deactivate access through that audience. Existing everyone shares are kept and become active again when sharing with everyone is re-enabled, unless their audience has been changed or removed. Saving a sharing form while sharing with everyone is disabled may change its audience. <a href="{$a}">Click here to remove existing "everyone shares".</a>',
    ],
    'settings_disable_externaccess_head' => [
        'Externen Zugriff deaktivieren',
        'Disable external access',
    ],
    'settings_disable_externaccess_body' => [
        'Deaktiviert öffentliche Freigabelinks für Kategorien und Sammelmappen einschließlich der darin enthaltenen Einträge. Vorhandene Links bleiben erhalten, funktionieren aber vorübergehend nicht. Dieselben Links funktionieren nach erneutem Aktivieren wieder, sofern der externe Zugriff für den jeweiligen Inhalt noch aktiviert ist. Das Speichern seiner Freigabeeinstellungen bei global deaktiviertem externem Zugriff kann dessen externe Freigabe ausschalten.',
        'Disable public sharing links for categories and collections, including access to the items they contain. Existing links are kept but stop working. The same links work again when external access is re-enabled, provided external sharing is still enabled for that content. Saving its sharing settings while external access is disabled can turn off its external sharing.',
    ],
    'settings_disable_shareemails_head' => [
        'Teilen von Sammelmappen per E-Mail deaktivieren',
        'Disable sharing collections by email',
    ],
    'settings_disable_shareemails_body' => [
        'Deaktiviert individuelle E-Mail-Freigabelinks für Sammelmappen.',
        'Disable individual email sharing links for collections.',
    ],
    'settings_disable_external_comments_head' => [
        'Kommentare in extern geteilten Inhalten ausblenden',
        'Hide comments in externally shared content',
    ],
    'settings_disable_external_comments_body' => [
        'Blendet Kommentare beim Zugriff auf Kategorien, Sammelmappen und deren Einträge über öffentliche Freigabelinks aus.',
        'Hide comments when categories or collections and their items are accessed through public sharing links.',
    ],
    // 'block_exaport_app_externaleportfolio_head' => [
    //     'Dateien in Mahara speichern',
    //     'Save files to mahara if checked, save to exaport if not checked',
    // ],
    // 'block_exaport_app_externaleportfolio_body' => [
    //     'App: Setze das Häkchen um Dateien in Mahara zu speichern, ansonsten werden Datein im exabis ePortfolio hinterlegt.',
    //     'For App',
    // ],
    'block_exaport_maxbytes' => [
        'Maximale Upload-Dateigröße in Exabis ePortfolio',
        'Maximum uploaded file size in Exabis ePortfolio',
    ],
    'block_exaport_maxbytes_body' => [
        'Maximale Dateigröße, die Dateien haben können, die im Exabis ePortfolio hochgeladen werden. <br> Wert für diese Seite ist: {$a->sitemaxbytes}. Siehe <a href="{$a->settingsurl}">Einstellungen</a>',
        'This specifies a maximum size that uploaded files can be throughout the Exabis ePortfolio.<br> Value for whole site is: {$a->sitemaxbytes}. See <a href="{$a->settingsurl}">settings</a>',
    ],
    'block_exaport_userquota' => [
        'Dateikontingent Exabis ePortfolio pro Nutzer/in',
        'User quota for Exabis ePortfolio',
    ],
    'block_exaport_userquota_body' => [
        'Maximale Anzahl an Bytes, die eine Person im Exabis ePortfolio speichern kann. <br> Wert für diese Website ist: {$a->bytes}. Siehe <a href="{$a->settingsurl}">Einstellungen</a>',
        'The maximum number of bytes that a user can store in their own Exabis ePortfolio.<br> Value for whole site is: {$a->bytes}. See <a href="{$a->settingsurl}">settings</a>',
    ],
    'block_exaport_multiplefilesinitem' => [
        'Mehrere Dateien in Datei-Seite hochladen',
        'Multiple files in "File" page',
    ],
    'block_exaport_multiplefilesinitem_body' => [
        'Limit: 10 Dateien',
        'limit: 10 files',
    ],
    'block_exaport_copytomyportfolio' => [
        '„In mein Portfolio kopieren“ aktivieren',
        'Enable "Copy to my portfolio"',
    ],
    'block_exaport_copytomyportfolio_body' => [
        'Nutzer/innen können Seiten aus einer geteilten Kategorie in ihre eigene Sammelmappe kopieren.',
        'User will be able to copy pages from a shared category into their own collection',
    ],
    'block_exaport_app_alloweditdelete_head' => [
        'Teilnehmer/innen können Inhalte nach einem Feedback von Trainer/innen bearbeiten und/oder löschen.',
        'Students are allowed to edit and delete items after teacher reviews',
    ],
    'block_exaport_app_alloweditdelete_head_alternative' => [
        'Teilnehmer/innen können Inhalte nach einem Feedback von Trainer/innen bearbeiten und/oder löschen.',
        'Students are allowed to edit and delete items after teacher reviews',
    ],
    'block_exaport_app_alloweditdelete_body' => [
        'Nur in Kombination mit Exabis Competence Grid und Dakora sinnvoll',
        'Only useful in combination with Exabis Competence Grid and dakora',
    ],
    'delete_all_shareall' => [
        'Alle vorhandenen Freigaben an „Alle mit einem Nutzerkonto“ für Einträge, Kategorien und Sammelmappen entfernen? Sie werden nach erneutem Aktivieren nicht wiederhergestellt. Andere Freigabearten bleiben unverändert.',
        'Remove all existing "Everyone with an account" shares from items, categories and collections? They will not be restored when sharing with everyone is re-enabled. Other sharing methods remain unchanged.',
    ],
    'block_exaport_teachercanseeartifactsofstudents_head' => [
        'Trainer/innen können ALLE Seiten der eigenen Teilnehmer/innen einsehen',
        'Teacher can see ALL pages of own students',
    ],
    'block_exaport_teachercanseeartifactsofstudents_head_alternative' => [
        'Trainer/innen können ALLE Seiten der eigenen Teilnehmer/innen einsehen',
        'Teacher can see ALL pages of own students',
    ],
    'block_exaport_teachercanseeartifactsofstudents_body' => [
        'Vertrauenswürdige Trainer/innen müssen im jeweiligen Profil als solche definiert werden. Dies funktioniert nur, wenn obige Option aktiviert ist.<br />{$a}Vertrauenswürdige Trainer/innen können die Seiten von Teilnehmer/innen in den Kursen einsehen, in denen ihnen eine Trainerrolle zugewiesen ist.<br />Teilnehmer/innen können diesen Zugriff nicht deaktivieren. Dies hat keine Auswirkungen auf die Gewährung von Zugriffen für andere Teilnehmer/innen.',
        'Trusted teachers have to be configured in their individual profiles and this will only work, if the option above has been activated.<br />{$a}The list of students for each trusted teacher are generated according to their course enrollments.<br />Students cannot disable this access. Access to other users can be given as before.',
    ],
    'block_exaport_teachercanseeartifactsofstudents_configurationlink' => [
        'Erforderliches Profilfeld für vertrauenswürdige Trainer/innen erstellen',
        'Add required user profile field',
    ],
    'block_exaport_confirm_profilefield_create' => [
        'Möchten Sie wirklich das Profilfeld für vertrauenswürdige Trainer/innen erstellen?',
        'Do you really want to add the required profile field?',
    ],
    'block_exaport_confirm_profilefield_exists' => [
        'Das erforderliche Feld existiert bereits',
        'Profile field for trusted teacher already exists',
    ],
    'block_exaport_profilefield_created' => [
        'Das erforderliche Feld wurde hinzugefügt',
        'Profile field for trusted teacher was added',
    ],

    // === Resume.
    'resume_template_newresume' => [
        '<h2>Mein Lebenslauf</h2>',
        '<h2>My new CV</h2>',
    ],
    'resume_my' => [
        'Mein Lebenslauf',
        'My CV',
    ],
    'resume_cover' => [
        'Begleit-Informationen',
        'About me',
    ],
    'resume_coversaved' => [
        'Begleitinformationen gespeichert',
        'Cover saved',
    ],
    'resume_eduhistory' => [
        'Bildungs-Karriere',
        'Education history',
    ],
    'resume_edu' => [
        'Bildung',
        'Education',
    ],
    'resume_edusaved' => [
        'Bildungsverlauf gespeichert',
        'Education saved',
    ],
    'resume_deleteeduconfirm' => [
        'Möchten Sie wirklich den Eintrag löschen?',
        'Do you really want to delete this education?',
    ],
    'resume_edudeleted' => [
        'Eintrag gelöscht',
        'Education deleted',
    ],
    'resume_employhistory' => [
        'Beschäftigungs-Historie',
        'Employment history',
    ],
    'resume_employ' => [
        'Beschäftigung',
        'Employment',
    ],
    'resume_employsaved' => [
        'Beschäftigung gespeichert',
        'Employment saved',
    ],
    'resume_deleteemployconfirm' => [
        'Möchten Sie wirklich den Eintrag löschen?',
        'Do you really want to delete this employment?',
    ],
    'resume_employdeleted' => [
        'Beschäftigung gelöscht',
        'Employment deleted',
    ],
    'resume_interests' => [
        'Interessen',
        'Interests',
    ],
    'resume_interestssaved' => [
        'Interessen gespeichert',
        'Interests saved',
    ],
    'resume_startdate' => [
        'Start-Datum',
        'Start date',
    ],
    'resume_enddate' => [
        'End-Datum',
        'End date',
    ],
    'resume_institution' => [
        'Bildungseinrichtung',
        'Institution ',
    ],
    'resume_institutionaddress' => [
        'Adresse der Bildungseinrichtung',
        'Institution address',
    ],
    'resume_qualification' => [
        'Qualifikation',
        'Qualification',
    ],
    'resume_qualtype' => [
        'Art der Qualifikation',
        'Qualification type',
    ],
    'resume_qualname' => [
        'Bezeichnung der Qualifikation',
        'Qualification name',
    ],
    'resume_qualdescription' => [
        'Beschreibung der Qualifikation',
        'Qualification description',
    ],
    'resume_files' => [
        'Anhänge',
        'Attachments',
    ],
    'resume_employer' => [
        'Arbeitgeber',
        'Employer',
    ],
    'resume_employeraddress' => [
        'Adresse des Arbeitgebers',
        'Employer address',
    ],
    'resume_jobtitle' => [
        'Job-Titel',
        'Job title',
    ],
    'resume_position' => [
        'Position',
        'Position',
    ],
    'resume_positiondescription' => [
        'Beschreibung der Position',
        'Position description',
    ],
    'resume_certif' => [
        'Zertifikate, Akkreditierungen, Auszeichnungen',
        'Certifications, accreditations and awards',
    ],
    'resume_date' => [
        'Datum',
        'Date',
    ],
    'resume_title' => [
        'Titel',
        'Title',
    ],
    'resume_description' => [
        'Beschreibung',
        'description',
    ],
    'resume_certifsaved' => [
        'Zertifikat, Akkreditierung bzw. Auszeichnung gespeichert',
        'Certification, accreditation or award saved',
    ],
    'resume_deletecertifconfirm' => [
        'Möchten Sie wirklich den Eintrag löschen?',
        'Do you really want to delete this certification, accreditation or award?',
    ],
    'resume_certifdeleted' => [
        'Zertifikat, Akkreditierung bzw. Auszeichnung gelöscht',
        'Certification, accreditation or award deleted',
    ],
    'resume_public' => [
        'Bücher und Publikationen',
        'Books and publications',
    ],
    'resume_contribution' => [
        'Beiträge',
        'Contribution',
    ],
    'resume_contributiondetails' => [
        'Details zum Beitrag',
        'Details of your contribution',
    ],
    'resume_url' => [
        'URL',
        'URL',
    ],
    'resume_publicsaved' => [
        'Bücher und Publikationen gespeichert',
        'Books and publications saved',
    ],
    'resume_deletepublicconfirm' => [
        'Möchten Sie wirklich den Eintrag löschen?',
        'Do you really want to delete this book or publication?',
    ],
    'resume_publicdeleted' => [
        'Buch oder Publikation gelöscht',
        'Book or publication deleted',
    ],
    'resume_mbrship' => [
        'Mitgliedschaften',
        'Memberships',
    ],
    'resume_mbrshipsaved' => [
        'Mitgliedschaften gespeichert',
        'Membership saved',
    ],
    'resume_deletembrshipconfirm' => [
        'Möchten Sie wirklich den Eintrag löschen?',
        'Do you really want to delete this membership?',
    ],
    'resume_mbrshipdeleted' => [
        'Mitgliedschaft gelöscht',
        'Membership deleted',
    ],
    'resume_linkedin' => [
        'LinkedIn-Profil',
        'LinkedIn profile',
    ],
    'resume_linkedinsaved' => [
        'LinkedIn-Profil gespeichert',
        'LinkedIn profile saved',
    ],
    'resume_deletelinkedinconfirm' => [
        'Möchten Sie wirklich den Eintrag löschen?',
        'Do you really want to delete this membership?',
    ],
    'resume_linkedindeleted' => [
        'LinkedIn-Profil gelöscht',
        'LinkedIN profile deleted',
    ],
    'resume_mygoals' => [
        'Meine Ziele',
        'My goals',
    ],
    'resume_goals' => [
        'Ziele',
        'Goals',
    ],
    'resume_goalspersonal' => [
        'Persönliche Ziele',
        'Personal goals',
    ],
    'resume_goalsacademic' => [
        'Bildungsziele',
        'Academic goals',
    ],
    'resume_goalscareers' => [
        'Karriereziele',
        'Career goals',
    ],
    'resume_goalspersonalsaved' => [
        'Persönliche Ziele gespeichert',
        'Personal goals saved',
    ],
    'resume_goalsacademicsaved' => [
        'Bildungsziele gespeichert',
        'Academic goals saved',
    ],
    'resume_goalscareerssaved' => [
        'Karriereziele gespeichert',
        'Careers goals saved',
    ],
    'resume_myskills' => [
        'Meine Kompetenzen',
        'My skills',
    ],
    'resume_skills' => [
        'Kompetenzen',
        'Skills',
    ],
    'resume_skillspersonal' => [
        'Persönliche Kompetenzen',
        'Personal skills',
    ],
    'resume_skillsacademic' => [
        'Bildungs-Kompetenzen',
        'Academic skills',
    ],
    'resume_skillscareers' => [
        'Karriere-Kompetenzen',
        'Career skills',
    ],
    'resume_skillspersonalsaved' => [
        'Persönliche Kompetenzen gespeichert',
        'Personal skills saved',
    ],
    'resume_skillsacademicsaved' => [
        'Bildungs-Kompetenzen gespeichert',
        'Academic skills saved',
    ],
    'resume_skillscareerssaved' => [
        'Karriere-Kompetenzen gespeichert',
        'Careers skills saved',
    ],
    'resume_goalscomp' => [
        'Kompetenzen',
        'Educational standards',
    ],
    'resume_skillscomp' => [
        'Kompetenzen',
        'Educational standards',
    ],
    'resume_badges' => [
        'Badges',
        'Badges',
    ],
    'resume_exportto_europass' => [
        'Export für Europass',
        'Export to Europass',
    ],
    'resume_exportto_europass_intro' => [
        '<p>Das Tool hilft den Nutzer/innen bei der Ermittlung von Lern- und Karrieremöglichkeiten. Im Hinblick auf Beratung und Service-Angebot ist das Profil auch für Arbeitgeber/innen, Freiwilligenorganisationen, Recruiter/innen, Laufbahnberater/innen, Jugendorganisationen, Bildungseinrichtungen und andere Organisationen interessant.</p>
        <p>Sie können Ihren Lebenslauf aus Exabis ePortfolio in Ihr Europass-Profil übernehmen.<br>
            Importieren Sie die erzeugte XML-Datei auf der Seite <a href="https://europa.eu/europass/eportfolio/screen/cv-editor?lang=de" target="_blank">Hier können Sie Ihren Lebenslauf erstellen</a><br>
            (Melden Sie sich am besten vorher bei Europass an.)<br>
            Klicken Sie auf „<strong>Europass-Lebenslauf importieren</strong>“ und laden Sie die XML-Datei hoch, die Sie über die unten stehende Schaltfläche erzeugen können.
        </p>

    Ein paar Kurznotizen:<br>
    <ul><li>Der generierte Lebenslauf sollte auf alle Fälle nochmals kontrolliert werden</li>
        <li>Persönliche Daten werden aus den persönlichen Moodle-Informationen generiert</li>
        <li>Alle Datumsangaben sollten überprüft werden</li>
        <li>Bilder die über die HTML-Editoren eingefügt wurden werden nicht exportiert</li>
        <li>Texte die über die HTML-Editoren eingefügt wurden müssen unter Umständen neu formatiert werden</li>
        <li>Dateianhänge werden beim Export für Europass nicht in die XML-Datei aufgenommen.</li>
    </ul>',
        '<p>The Europass profile can help people to plan their learning and career development. The profile can be used by organisations – employers, volunteer organisations, recruiters, guidance practitioners, youth organisations, education and training institutions and more – as part of the support and services they offer to people.</p>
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
    </ul>',
    ],
    'resume_exportto_europass_getXML' => [
        'XML herunterladen',
        'Download XML',
    ],
    'resume_expand' => [
        'Alles öffnen',
        'Expand all',
    ],
    'resume_collaps' => [
        'Alles schließen',
        'Collaps all',
    ],

    // === Structure sharing.
    'shared_categories' => [
        'Geteilte Kategorien',
        'Shared Categories',
    ],
    'shared_categories_of' => [
        'Geteilte Kategorien von {$a}',
        'Shared categories of {$a}',
    ],
    'nothingstructureshared' => [
        'Keine geteilten Strukturen',
        'Nobody is sharing a structure with you',
    ],
    'browsecategory' => [
        'Inhalt anzeigen',
        'Browse this category',
    ],
    'copycategory' => [
        'In mein Portfolio kopieren',
        'Copy to my Portfolio',
    ],
    'sharedArtefacts' => [
        'Seiten, die über Kategorien mit Ihnen geteilt wurden',
        'Pages shared with you via categories',
    ],
    'shareditems_category' => [
        'Gruppen-Portfolios, die mit Ihnen geteilt wurden',
        'Group portfolios shared with you',
    ],
    'create_as_note' => [
        'Als Seite hinzufügen',
        'Create as Page',
    ],
    'category_not_found' => [
        'Kategorie nicht gefunden',
        'Category not found',
    ],
    'root_category' => [
        'Hauptkategorie',
        'Root Category',
    ],
    'current_category' => [
        'Aktuelle Kategorie',
        'Current Category',
    ],
    'change_layout' => [
        'Darstellung wechseln',
        'Change Layout',
    ],
    'details' => [
        'Details',
        'Details',
    ],
    'tiles' => [
        'Kacheln',
        'Tiles',
    ],
    'category_up' => [
        'übergeordnete Kategorie',
        'back to Parent Category',
    ],
    'supported' => [
        'Projekt wurde unterstützt von',
        'supported by',
    ],
    'developed' => [
        'entwickelt von',
        'developed by',
    ],
    'myfilearea' => [
        'Mein Dateibereich',
        'My file area',
    ],
    'show_mystudents' => [
        'Meine Teilnehmer/innen',
        'My students',
    ],
    'show_sharedbyuser' => [
        'Von Nutzer/innen geteilt',
        'Shared by users',
    ],
    'enrolled_courses' => [
        'mit folgenden Kursen verknüpft',
        'Related with courses',
    ],
    'browseportfolio' => [
        'Inhalt anzeigen',
        'Browse this portfolio',
    ],

    // === Language categories.
    'lang_categories' => [
        '',
        '',
    ],

    // === Message.
    'messageprovider:sharing' => [
        'Nachricht, wenn ein/e Nutzer/in etwas mit mir teilt',
        'Sharing notifications',
    ],

    'messageprovider:viewupdated' => [
        'Nachricht, wenn ein/e Nutzer/in eine mit mir geteilte Sammelmappe aktualisiert',
        'Updated collection notifications',
    ],

    'messageprovider:categoryupdated' => [
        'Nachricht bei Änderungen in einer mit mir geteilten Kategorie',
        'Updated category notifications',
    ],

    // === Not Used Anymore.
    // 'i_shared' => [
    //     'Ich habe ein Eportfolio mit Ihnen geteilt',
    //     'I shared an eportfolio view with you',
    // ],
    'i_shared' => [
        '{$a->sendername} hat die Sammelmappe {$a->title} mit Ihnen geteilt',
        '{$a->sendername} shared the collection {$a->title} with you',
    ],
    'i_updated' => [
        '{$a->sendername} hat Änderungen an der Sammelmappe {$a->title} vorgenommen, welche mit Ihnen geteilt ist.',
        '{$a->sendername} made changes to the collection {$a->title} shared with you.',
    ],
    'i_updated_category' => [
        '{$a->sendername} hat Änderungen an der geteilten Kategorie "{$a->title}" vorgenommen',
        '{$a->sendername} made changes to the shared category "{$a->title}"',
    ],
    'i_updated_page' => [
        '{$a->sendername} hat die mit Ihnen geteilte Seite "{$a->title}" aktualisiert.',
        '{$a->sendername} updated the Page "{$a->title}" shared with you.',
    ],
    'page_notification_category' => [
        '{$a->sendername} hat die Seite „{$a->page}“ in der geteilten Kategorie „{$a->category}“ gespeichert.',
        '{$a->sendername} saved the Page "{$a->page}" in the shared Category "{$a->category}".',
    ],
    'page_notification_direct' => [
        '{$a->sendername} hat die mit Ihnen geteilte Seite „{$a->page}“ gespeichert.',
        '{$a->sendername} saved the Page "{$a->page}", which is shared with you.',
    ],
    'page_notification_open' => [
        'Seite öffnen',
        'Open Page',
    ],
    'page_notification_no_recipients' => [
        'Die Seite wurde gespeichert. Es gibt keine Empfänger/innen für die Benachrichtigung.',
        'The Page was saved. There were no eligible recipients to notify.',
    ],
    'page_notification_send_failed' => [
        'Die Seite wurde gespeichert. Es konnten nicht alle Benachrichtigungen gesendet werden.',
        'The Page was saved. Some notifications could not be sent.',
    ],
    'addstdcat' => [
        'Standardkategorien importieren',
        'import standard categories',
    ],
    'incompatible_video' => [
        'Um dieses Video anzusehen, bitte den direkten Link benutzen: {$a->link}',
        'To view this video please use the direct link: {$a->link}',
    ],
    'download_pdf' => [
        'Download as Pdf',
        'Download as Pdf',
    ],
    'pdf_settings' => [
        'PDF-Einstellungen',
        'Pdf settings',
    ],
    'pdf_settings_description' => [
        'Wenn Sie spezielle oder ungewöhnliche Schriftzeichen verwenden, kann es zu Problemen mit dem generierten PDF kommen. Sie können daher versuchen, unterschiedliche Schriftarteinstellungen zu verwenden.<br>
			Ihre PDF-Einstellungen werden für diese Sammelmappe gespeichert.<br>Wenn Ihre Sammelmappe mit anderen Nutzer/innen geteilt wird, sehen diese das PDF mit Ihren Einstellungen.<br>
			Nicht-standardisierte Schriftarten können einige Optionen wie Fett, Kursiv usw. verlieren.',
        'If you use some special or uncommon language characters the generated pdf can have problems. So, you can try to use different font settings<br>
            Your PDF settings will be saved for this collection.<br>So, if your collection is shared with other users - they will see the pdf with your settings.<br>
            Non-standard fonts can have some lost options like bold, italic, e.t.c.',
    ],
    'pdf_settings_fontfamily' => [
        'Schriftfamilie',
        'Font family',
    ],
    'pdf_settings_fontsize' => [
        'Grundlegende Schriftgröße',
        'Basic font size',
    ],
    'pdf_settings_showmetadata' => [
        'Metadaten zur Sammelmappe hinzufügen',
        'Add collection meta data',
    ],
    'pdf_settings_showusername' => [
        'Name',
        'user name',
    ],
    'pdf_settings_showuserpicture' => [
        'Profilbild',
        'user picture',
    ],
    'pdf_settings_showuseremail' => [
        'E-Mail-Adresse',
        'user email',
    ],
    'pdf_settings_showuserphone' => [
        'Telefonnummer',
        'user phone',
    ],
    'pdf_customfont' => [
        'Nutzerdefinierte Schriftart hochladen',
        'Upload custom font',
    ],
    'pdf_settings_uploadfont' => [
        'Eigene Schriftart hochladen',
        'Upload self font',
    ],
    'pdf_settings_pagesize' => [
        'Seitengröße',
        'Page size',
    ],
    'pdf_settings_pageorient' => [
        'Seitenausrichtung',
        'Page orientation',
    ],
    'pdf_settings_pageorient.portrait' => [
        'Hochformat',
        'Portrait',
    ],
    'pdf_settings_pageorient.landscape' => [
        'Querformat',
        'Landscape',
    ],
    'pdf_customfont_help' => [
        'Sie können Ihre eigene .ttf-Datei hochladen. Wir werden versuchen, sie für die PDF-Erstellung zu verwenden.',
        'Your can upload own .ttf file. We will try to use it for PDF generation.',
    ],
    'pdf_settings_fontfamily_fixedgroup' => [
        'Vordefinierte Schriften',
        'Predefined fonts',
    ],
    'pdf_settings_fontfamily_customgroup' => [
        'Nutzerdefinierte hochgeladene Schriftarten',
        'Custom uploaded fonts',
    ],
    'settings_layout_settings_heading' => [
        'Layout-Einstellungen',
        'Layout settings',
    ],
    'block_exaport_allowcustomlayout_head' => [
        'Nutzerdefinierte Optionen für das Layout der Sammelmappen für Sammelmappen-Eigentümer/innen',
        'Custom options for the collection layout for collection owners',
    ],
    'block_exaport_allowcustomlayout_body' => [
        'Ermöglicht die Verwendung nutzerdefinierter Layout-Einstellungen für Sammelmappen (ähnlich den unten aufgeführten Optionen) für reguläre Eigentümer/innen der Sammelmappen.',
        'Allows to use custom collection layout settings (similar to options below) for regular owners of the collection',
    ],
    'settings_layout_settings_description' => [
        'Hier können Sie einige Layout-Optionen der Sammelmappe ändern oder eigene nutzerdefinierte CSS-Regeln verwenden, um die Sammelmappe nach Ihren Wünschen zu gestalten.<br>Diese Einstellungen werden als Standardeinstellungen <strong>für alle Sammelmappen</strong> verwendet.',
        'Here you can change some collection layout options or use own custom CSS rules to have the collection as you want<br>These settings will be used as default settings <strong>for all collections</strong>',
    ],
    'layout_settings' => [
        'Layout-Einstellungen',
        'Layout settings',
    ],
    'layout_settings_description' => [
        'Hier können Sie einige Layout-Optionen der Sammelmappe ändern oder eigene nutzerdefinierte CSS-Regeln verwenden, um die Sammelmappe nach Ihren Wünschen zu gestalten.',
        'Here you can change some collection layout options or use own custom CSS rules to have the collection as you want',
    ],
    'layout_settings_font_size' => [
        'Schriftgröße',
        'Font size',
    ],
    'layout_settings_border_width' => [
        'Randbreite',
        'Border width',
    ],
    'layout_settings_font_weight' => [
        'Fett',
        'Bold',
    ],
    'layout_settings_border_width_only_bottom' => [
        'Nur unterer Rand',
        'Only bottom border',
    ],
    'layout_settings_view_headers' => [
        'Überschriften der Sammelmappen-Blöcke',
        'Headers of collection blocks',
    ],
    'layout_settings_view_content' => [
        'Inhalt der Sammelmappen-Blöcke',
        'Content of collection blocks',
    ],
    'layout_settings_custom_css' => [
        'Nutzerdefinierte CSS-Regeln',
        'Custom CSS',
    ],
    'layout_settings_custom_css_description' => [
        'Hier können Sie eigene nutzerdefinierte CSS-Regeln verwenden.',
        'You can use own custom CSS rules here',
    ],
    'selected_competencies' => [
        'Erreichte Kompetenz',
        'Achieved Competency',
    ],
    'forms.item.title' => [
        'Titel',
        'Title',
    ],
    'forms.item.title_help' => [
        '',
        '',
    ],
    'forms.item.project_description' => [
        'Der Grund hinter diesem Projekt',
        'The why behind this project',
    ],
    'forms.item.project_description_help' => [
        '<strong>Erklären Sie kurz den Zweck Ihrer Arbeit:</strong>
			<ul>
				<li>Welches Problem wurde damit angesprochen?</li>
				<li>Welche Fähigkeiten wollten Sie entwickeln?</li>
				<li>Was war der Kontext?</li>
			</ul>',
        '<strong>Briefly explain the purpose of your work:</strong><ul>
                <li>What problem did it address?</li>
                <li>What skills did you aim to develop?</li>
                <li>What was the context?</li>
            </ul>',
    ],
    'forms.item.project_description_editor' => [
        'Der Grund hinter diesem Projekt',
        'The why behind this project',
    ],
    'forms.item.project_description_editor_help' => [
        '<strong>Erklären Sie kurz den Zweck Ihrer Arbeit:</strong>
			<ul>
				<li>Welches Problem wurde angesprochen?</li>
				<li>Welche Fähigkeiten wollten Sie entwickeln?</li>
				<li>Was war der Kontext?</li>
			</ul>',
        '<strong>Briefly explain the purpose of your work:</strong>
            <ul>
                <li>What problem did it address?</li>
                <li>What skills did you aim to develop?</li>
                <li>What was the context?</li>
            </ul>',
    ],
    'forms.item.project_process' => [
        'Umsetzung des Projekts',
        'Making it happen',
    ],
    'forms.item.project_process_help' => [
        '<strong>Beschreiben Sie Ihren Weg:</strong>
			<ul>
				<li>Welche Schritte haben Sie unternommen, um dieses Projekt abzuschließen?</li>
				<li>Welche Herausforderungen sind Ihnen begegnet und wie haben Sie sie gemeistert?</li>
				<li>Welche Ressourcen haben Sie genutzt?</li>
			</ul>',
        '<strong>Describe your journey:</strong>
            <ul>
                <li>What steps did you take to complete this project?</li>
                <li>What challenges did you encounter, and how did you overcome them?</li>
                <li>What resources did you use?</li>
            </ul>',
    ],
    'forms.item.project_process_editor' => [
        'Umsetzung des Projekts',
        'Making it happen',
    ],
    'forms.item.project_process_editor_help' => [
        '<strong>Beschreiben Sie Ihren Weg:</strong>
			<ul>
				<li>Welche Schritte haben Sie unternommen, um dieses Projekt abzuschließen?</li>
				<li>Welche Herausforderungen sind Ihnen begegnet und wie haben Sie sie gemeistert?</li>
				<li>Welche Ressourcen haben Sie genutzt?</li>
			</ul>',
        '<strong>Describe your journey:</strong>
            <ul>
                <li>What steps did you take to complete this project?</li>
                <li>What challenges did you encounter, and how did you overcome them?</li>
                <li>What resources did you use?</li>
            </ul>',
    ],
    'forms.item.project_result' => [
        'Ergebnisse und Erkenntnisse',
        'Results and learnings',
    ],
    'forms.item.project_result_help' => [
        '<strong>Fassen Sie die Ergebnisse Ihres Projekts kurz zusammen:</strong>
			<ul>
				<li>Was haben Sie erreicht?</li>
				<li>Welche Fähigkeiten und Kompetenzen haben Sie durch diese Arbeit entwickelt oder gestärkt?</li>
				<li>Was haben Sie über sich und Ihre Fähigkeiten gelernt?</li>
				<li>Was würden Sie das nächste Mal anders machen?</li>
			</ul>',
        '<strong>Briefly summarize the outcomes of your project:</strong>
                <ul>
                    <li>What did you achieve?</li>
                    <li>What skills and competencies did you develop or strengthen through this work?</li>
                    <li>What did you learn about yourself and your abilities?</li>
                    <li>What would you do differently next time?”</li>
                </ul>',
    ],
    'forms.item.project_result_editor' => [
        'Ergebnisse und Erkenntnisse',
        'Results and learnings',
    ],
    'forms.item.project_result_editor_help' => [
        '<strong>Fassen Sie die Ergebnisse Ihres Projekts kurz zusammen:</strong>
			<ul>
				<li>Was haben Sie erreicht?</li>
				<li>Welche Fähigkeiten und Kompetenzen haben Sie durch diese Arbeit entwickelt oder gestärkt?</li>
				<li>Was haben Sie über sich und Ihre Fähigkeiten gelernt?</li>
				<li>Was würden Sie das nächste Mal anders machen?</li>
			</ul>',
        '<strong>Briefly summarize the outcomes of your project:</strong>
                <ul>
                    <li>What did you achieve?</li>
                    <li>What skills and competencies did you develop or strengthen through this work?</li>
                    <li>What did you learn about yourself and your abilities?</li>
                    <li>What would you do differently next time?”</li>
                </ul>',
    ],
    'item.project_information' => [
        'Projekt Information',
        'Project Information',
    ],
    'view_saved' => [
        'Sammelmappe gespeichert',
        'Collection saved',
    ],
    'view_sharing_updated' => [
        'Freigabeeinstellungen gespeichert',
        'Collection sharing updated',
    ],
    'list' => [
        'Liste',
        'List',
    ],
    'what_is_embed_code_title' => [
        'Was ist ein Einbettungscode?',
        'What is embed code?',
    ],
    'what_is_embed_code_content' => [
        '<p>Einbettungscode ist ein Code, der von einer Drittanbieter-Website wie YouTube oder Twitter generiert wird und den Sie kopieren und auf Ihrer eigenen Webseite einfügen können. Dieser eingebettete Code zeigt dann dasselbe Medium, dieselbe Anwendung oder denselben Feed auf Ihrer Webseite wie im Original.</p>
			<p>Wir bieten Anleitungen für die beliebtesten Videoplattformen wie YouTube oder Vimeo.</p>
			<p><strong>So finden Sie den Einbettungscode auf YouTube:</strong></p>
			<ol>
				<li>Gehen Sie zu YouTube.</li>
				<li>Gehen Sie zu dem Video, das Sie einbetten möchten.</li>
				<li>Klicken Sie auf den <strong>Teilen-Link</strong> unter dem Video und dann auf den <strong>Einbetten-Link</strong>.</li>
				<li>Klicken Sie auf die Schaltfläche <strong>Kopieren</strong> im unteren Bereich des geöffneten Fensters.</li>
				<li>Der Einbettungslink wird blau markiert und in die Zwischenablage kopiert.</li>
				<li>Fügen Sie den Code in das Textfeld von exabis E-portfolio ein.</li>
			</ol>
			<p><strong>So finden Sie den Einbettungscode auf Vimeo:</strong></p>
			<ol>
				<li>Gehen Sie zu Vimeo.</li>
				<li>Gehen Sie zu dem Video, das Sie einbetten möchten.</li>
				<li>Klicken Sie auf die Schaltfläche <strong>Teilen</strong> oben rechts im Video.</li>
				<li>Ein Popup-Fenster mit den Einbettungslink-Informationen wird angezeigt. Kopieren Sie nur den <strong>&lt;<i>iframe</i>&gt;</strong>-Teil des Einbettungslinks.
					Beispiel:<br>
					<ol>
						<li>
							Der gesamte Einbettungslink zeigt Folgendes:<br>
							<textarea disabled=\'true\' style=\'border: none;background-color:white;width:100%;font-size:0.75em;\'>&lt;iframe src=&quot;https://player.vimeo.com/video/1233456789&quot; width=&quot;640&quot; height=&quot;360&quot; frameborder=&quot;0&quot; allow=&quot;autoplay; fullscreen&quot; allowfullscreen&gt;&lt;/iframe&gt;&lt;p&gt;&lt;a href=&quot;https://vimeo.com/1233456789&quot;&gt;1- Automation Opening[2]&lt;/a&gt; von &lt;a href=&quot;https://vimeo.com/user98765432&quot;&gt;R1 Marketing&lt;/a&gt; auf &lt;a href=&quot;https://vimeo.com&quot;&gt;Vimeo&lt;/a&gt;.&lt;/p&gt;</textarea>
						</li>
						<li>
							Kopieren Sie nur den <strong>&lt;<i>iframe</i>&gt;</strong>-Teil:<br>
							<textarea disabled=\'true\' style=\'border: none;background-color:white;width:100%;font-size:0.75em;\'>&lt;iframe src=&quot;https://player.vimeo.com/video/1233456789&quot; width=&quot;640&quot; height=&quot;360&quot; frameborder=&quot;0&quot; allow=&quot;autoplay; fullscreen&quot; allowfullscreen&gt;&lt;/iframe&gt;</textarea>
						</li>
					</ol>
				<li>Fügen Sie diesen Code in das Textfeld von exabis E-portfolio ein.</li>
			</ol>
            ',
        '<p>Embed code is code that is generated by a third-party website such as YouTube or Twitter, that a user can copy and paste into his or her own webpage.  This embedded code will then show the same media, application, or feed on the user\'s web page as it does in the original source.</p>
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
            ',
    ],

    // === Privacy wordings
    'privacy:metadata:block_exaportuser' => [
        'Nutzerdaten von Exabis ePortfolio',
        'user\'s data from exabis e-portfolio',
    ],
    'privacy:metadata:block_exaportuser:user_id' => [
        'Nutzer-ID',
        'user id',
    ],
    'privacy:metadata:block_exaportuser:description' => [
        'Beschreibung',
        'description',
    ],
    'privacy:metadata:block_exaportuser:view_items_layout' => [
        'Anzeigelayout für Seiten',
        'user id',
    ],

    'privacy:metadata:block_exaportcate' => [
        'Kategorien der Person',
        'user\'s categories',
    ],
    'privacy:metadata:block_exaportcate:pid' => [
        'Hauptkategorie ID',
        'parent category id',
    ],
    'privacy:metadata:block_exaportcate:userid' => [
        'Nutzer-ID',
        'user id',
    ],
    'privacy:metadata:block_exaportcate:name' => [
        'Titel',
        'title',
    ],
    'privacy:metadata:block_exaportcate:timemodified' => [
        'letzte Änderung',
        'last modified',
    ],
    'privacy:metadata:block_exaportcate:courseid' => [
        'Kurs-ID',
        'course id',
    ],
    'privacy:metadata:block_exaportcate:description' => [
        'Beschreibung',
        'description',
    ],
    'privacy:metadata:block_exaportcate:subjid' => [
        'Raster ID',
        'related subject id',
    ],
    'privacy:metadata:block_exaportcate:topicid' => [
        'Kompetenzbereich ID',
        'related topic id',
    ],
    'privacy:metadata:block_exaportcate:source' => [
        'Source',
        'source',
    ],
    'privacy:metadata:block_exaportcate:sourceid' => [
        'Source-ID',
        'source id',
    ],
    'privacy:metadata:block_exaportcate:parent_ids' => [
        'Liste der übergeordneten IDs',
        'list of parent ids',
    ],
    'privacy:metadata:block_exaportcate:parent_titles' => [
        'List der übergeordneten Titel',
        'list of parent titles',
    ],
    'privacy:metadata:block_exaportcate:stid' => [
        'Schultyp ID',
        'schooltype id',
    ],
    'privacy:metadata:block_exaportcate:sourcemod' => [
        'Sourcemod',
        'sourcemod',
    ],
    'privacy:metadata:block_exaportcate:name_short' => [
        'Kurztitel',
        'short title',
    ],
    'privacy:metadata:block_exaportcate:shareall' => [
        'Freigegeben für alle? 0 - nicht freigegeben; 1 - für alle freigegeben; 2 - für Gruppen freigegeben',
        'shared for all? 0 - did not share; 1 - shared for all; 2 - shared for groups',
    ],
    'privacy:metadata:block_exaportcate:internshare' => [
        'intern geteilt?',
        'internal share?',
    ],
    'privacy:metadata:block_exaportcate:structure_shareall' => [
        'Als Struktur freigegeben? 0 - nicht freigegeben; 1 - für alle freigegeben; 2 - für Gruppen freigegeben',
        'shared as structure? : 0 - did not share; 1 - shared for all; 2 - shared for groups',
    ],
    'privacy:metadata:block_exaportcate:structure_share' => [
        'Als Struktur freigegeben? Siehe auch \'structure_shareall\'',
        'shared as structure? look also \'structure_shareall\'',
    ],

    'privacy:metadata:block_exaportitem' => [
        'Seite der Person',
        'user\'s page',
    ],
    'privacy:metadata:block_exaportitem:userid' => [
        'Eigentümer/in der Seite',
        'page\'s owner',
    ],
    'privacy:metadata:block_exaportitem:type' => [
        'Typ der Seite',
        'type of page',
    ],
    'privacy:metadata:block_exaportitem:categoryid' => [
        'Kategorie-ID',
        'category id',
    ],
    'privacy:metadata:block_exaportitem:name' => [
        'Name',
        'name',
    ],
    'privacy:metadata:block_exaportitem:url' => [
        'URL',
        'url',
    ],
    'privacy:metadata:block_exaportitem:intro' => [
        'Intro',
        'intro',
    ],
    'privacy:metadata:block_exaportitem:timemodified' => [
        'Zeit zuletzt geändert',
        'last modified time',
    ],
    'privacy:metadata:block_exaportitem:courseid' => [
        'Kurs-ID',
        'course id',
    ],
    'privacy:metadata:block_exaportitem:shareall' => [
        'Freigegeben für alle?',
        'shared for all?',
    ],
    'privacy:metadata:block_exaportitem:externaccess' => [
        'Externer Zugriff?',
        'external access?',
    ],
    'privacy:metadata:block_exaportitem:externcomment' => [
        'Kommentar für Externe',
        'comment for externals',
    ],
    'privacy:metadata:block_exaportitem:fileurl' => [
        'URL zur Datei',
        'url to file',
    ],
    'privacy:metadata:block_exaportitem:exampid' => [
        'zugehörige Beispiel-ID',
        'related example id',
    ],
    'privacy:metadata:block_exaportitem:langid' => [
        'Sprach-ID',
        'language id',
    ],
    'privacy:metadata:block_exaportitem:source' => [
        'Source',
        'source',
    ],
    'privacy:metadata:block_exaportitem:sourceid' => [
        'Source-ID',
        'source id',
    ],
    'privacy:metadata:block_exaportitem:iseditable' => [
        'Ist bearbeitbar?',
        'is editable?',
    ],
    'privacy:metadata:block_exaportitem:example_url' => [
        'Material-URL',
        'Example url',
    ],
    'privacy:metadata:block_exaportitem:parentid' => [
        'Übergeordnete ID',
        'parent id',
    ],

    'privacy:metadata:block_exaportitemcomm' => [
        'Kommentare zu Seiten',
        'comments for pages',
    ],
    'privacy:metadata:block_exaportitemcomm:itemid' => [
        'Id zu Seiten',
        'id of page',
    ],
    'privacy:metadata:block_exaportitemcomm:userid' => [
        'Autor/in des Kommentars',
        'author of comment',
    ],
    'privacy:metadata:block_exaportitemcomm:entry' => [
        'Kommentar',
        'comment',
    ],
    'privacy:metadata:block_exaportitemcomm:timemodified' => [
        'zuletzt geändert',
        'last modified',
    ],

    'privacy:metadata:block_exaportview' => [
        'Kommentar zu Seiten',
        'comments for page',
    ],
    'privacy:metadata:block_exaportview:userid' => [
        'Eigentümer/in der Sammelmappe',
        'owner of collection',
    ],
    'privacy:metadata:block_exaportview:name' => [
        'Name',
        'name',
    ],
    'privacy:metadata:block_exaportview:description' => [
        'Beschreibung',
        'description',
    ],
    'privacy:metadata:block_exaportview:timemodified' => [
        'zuletzt geändert',
        'last modified',
    ],
    'privacy:metadata:block_exaportview:shareall' => [
        'Für alle Teilen?',
        'shared for all?',
    ],
    'privacy:metadata:block_exaportview:externaccess' => [
        'Externer Zugriff?',
        'external access?',
    ],
    'privacy:metadata:block_exaportview:externcomment' => [
        'Kommentar von extern?',
        'comment from external?',
    ],
    'privacy:metadata:block_exaportview:langid' => [
        'Sprach-ID',
        'language id',
    ],
    'privacy:metadata:block_exaportview:layout' => [
        'Layout der Sammelmappe',
        'layout of the collection',
    ],
    'privacy:metadata:block_exaportview:sharedemails' => [
        'Liste freigegebener E-Mails',
        'shared emails list',
    ],
    'privacy:metadata:block_exaportview:autofill_artefacts' => [
        'Automatisches Ausfüllen bei Seiten aktiviert',
        'enabled autofill for page',
    ],

    'privacy:metadata:block_exaportresume' => [
        'Lebenslaufdaten',
        'resume data',
    ],
    'privacy:metadata:block_exaportresume:user_id' => [
        'Eigentümer/in des Lebenslaufs',
        'resume owner',
    ],
    'privacy:metadata:block_exaportresume:courseid' => [
        'Kurs-ID',
        'course id',
    ],
    'privacy:metadata:block_exaportresume:cover' => [
        'Inhalt des Deckblattes',
        'cover content',
    ],
    'privacy:metadata:block_exaportresume:interests' => [
        'Interessen',
        'interests',
    ],
    'privacy:metadata:block_exaportresume:goalspersonal' => [
        'persönliche Ziele',
        'personal goals',
    ],
    'privacy:metadata:block_exaportresume:goalsacademic' => [
        'akademische Ziele',
        'academic goals',
    ],
    'privacy:metadata:block_exaportresume:goalscareers' => [
        'Karriereziele',
        'careers goals',
    ],
    'privacy:metadata:block_exaportresume:skillspersonal' => [
        'Persönliche Fähigkeiten',
        'personal skills',
    ],
    'privacy:metadata:block_exaportresume:skillsacademic' => [
        'akademische Fähigkeiten',
        'academic skills',
    ],
    'privacy:metadata:block_exaportresume:skillscareers' => [
        'Karriere Fähigkeiten',
        'careers skills',
    ],
    'privacy:metadata:core_files' => [
        'Exabis ePortfolio speichert Dateien, die Nutzer/innen für Seiten, Lebenslaufeinträge und Kommentare hochladen.',
        'Exabis ePortfolio stores files which have been uploaded by the user to form part of pages, resume entries and comments.',
    ],
    'whyEportfolio' => [
        'Warum ein ePortfolio?',
        'Why ePortfolio',
    ],
    'whyEportfolio_description' => [
        '<h4>Machen Sie Arbeit sichtbar: Ihr digitales Portfolio</h4>
            <br>
            <p>Sie investieren viel Zeit und Energie in Aufgaben, Projekte oder Weiterbildungen. Oft verschwinden diese Ergebnisse jedoch nach der Abgabe oder dem Kursende in der Schublade, dabei spiegeln sie Ihr Können, Ihre Kreativität und Ihr Wissen wider.</p>
            <p>Mit einem <strong>ePortfolio</strong> haben Sie die Möglichkeit, Ihre Arbeiten, erworbenen Kompetenzen und Lernfortschritte sichtbar zu machen. So entsteht eine Sammlung, die Sie nicht nur für sich selbst dokumentieren, sondern auch mit Lehrenden, Institutionen oder potenziellen Arbeitgeber/innen teilen können.</p>
            <p>Von Präsentationen über Projektberichte bis hin zu Videos oder Zertifikaten – Ihr Portfolio macht Leistungen greifbar. Auch Microcredentials können integriert werden und unterstreichen Ihre Erfolge in Aus- und Weiterbildung.</p>
            <br>
            <h4>Was ist ein ePortfolio?</h4>
            <br>
            <p>Ein ePortfolio ist mehr als nur ein digitaler Lebenslauf. Es ist eine persönliche Sammlung Ihrer Arbeiten, die Ihre Fähigkeiten und Erfahrungen lebendig darstellt. Anders als ein klassischer CV bietet es echte Nachweise: Arbeitsproben, Reflexionen und den Kontext, in dem Sie Ihre Kompetenzen erworben haben.</p>
            <p>Mit Exabis ePortfolio können Sie mehrere Sammelmappen erstellen, passgenau für bestimmte Bewerbungen, Jobchancen oder Präsentationen. So zeigen Sie immer das, was für die jeweilige Situation am wichtigsten ist.</p>
            <br>
            <h4>Wie erstellen Sie Ihr ePortfolio?</h4>
            <br>
            <ol>
                <li><strong>Sammeln:</strong> Tragen Sie Ihre Arbeiten zusammen, seien es Aufgaben, Präsentationen, Projekte, Videos oder Ähnliches.</li>
                <li><strong>Auswählen:</strong> Entscheiden Sie sich für Ihre besten Arbeiten, die Ihre Stärken am deutlichsten zeigen.</li>
                <li><strong>Reflektieren:</strong> Ergänzen Sie kurze Beschreibungen, die Ihre Kompetenzen verdeutlichen und den Kontext erklären.</li>
                <li><strong>Gestalten:</strong> Bauen Sie ein Portfolio Schritt für Schritt auf und entwickeln Sie es laufend weiter.</li>
            </ol>
            <p>Mit Exabis ePortfolio geht das unkompliziert, flexibel und effizient. Sie haben jederzeit die Kontrolle darüber, wie Sie sich und Ihr Können präsentieren und machen sichtbar, was Sie einzigartig macht.</p>',
        '   <h4>Make Your Work Visible: Your Digital Portfolio</h4>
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
',
    ],
    'cofigureblock_cvinfo_help' => [
        'Sie sehen den aktuellen Status der ausgewählten Elemente in Ihrem Lebenslauf. Der Blockinhalt wird aktualisiert, wenn Sie später Änderungen an Elementen in Ihrem Lebenslauf vornehmen.',
        'You will see the current status of the selected items in your CV. The block content will be updated if you make changes to any items in your CV later.',
    ],
    'cofigureblock_cvinfo_cover' => [
        'Über mich',
        'About me',
    ],
    'cofigureblock_cvinfo_cover_actual' => [
        'Aktuellen Lebenslauf "Über mich" Inhalt hinzufügen',
        'add actual CV "About me" content',
    ],
    'create_view_content_help_title' => [
        'Gestalten Sie Ihre einzigartige Geschichte: Erstellen Sie Ihr Portfolio',
        'Craft Your Unique Story: Build Your Portfolio',
    ],
    'create_view_content_help_text' => [
        '<ul>
				<li><strong>Planen Sie Ihr Layout:</strong> Ziehen Sie Bausteine an die gewünschte Stelle und arrangieren Sie sie, um Ihre Geschichte zu erzählen. Verwenden Sie Spalten (verfügbar im Abschnitt "Layout"), um Ihr Portfolio zu planen.</li>
				<li><strong>Sorgen Sie für Übersichtlichkeit:</strong> Verwenden Sie Überschriften, Links und Notizen, um Ihre Inhalte effektiv zu strukturieren.</li>
				<li><strong>Personalisieren Sie Ihren Stil:</strong> Wählen Sie Schriftarten und Farben innerhalb der verfügbaren Optionen, um Ihrem Portfolio eine persönliche Note zu geben.</li>
			</ul>
			<strong>Denken Sie daran: Ihr e-Portfolio erzählt der Welt von Ihnen und Ihren Fähigkeiten. Machen Sie es klar, prägnant und ansprechend!</strong>',
        '<ul>
                <li><strong>Plan your layout:</strong> Drag and drop building blocks and arrange them to tell your story. Use columns (available in the "layout" section) to plan your portfolio.</li>
                <li><strong>Organize for clarity:</strong> Use headers, links, and notes to structure your content effectively.</li>
                <li><strong>Personalize your style:</strong> Choose fonts and colours within the available options to add a touch of you.</li>
            </ul>
            <strong>Remember: Your e-portfolio tells the world about you and your skills. Make it clear, concise, and engaging!</strong>
            ',
    ],
    'moreinfolink' => [
        'Mehr Informationen anzeigen ...',
        'Show more info ...',
    ],
    'badges_help' => [
        'Der Block mit Ihnen verliehenen Badges<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>Ihre Badges anzeigen</a>',
        'The block with badges granted to you<br><a href=\'{$a}\' target=\'_blank\' class=\'external-link\'>View your badges</a>',
    ],
    'view_preview_help_title' => [
        'Vorschau',
        'Preview',
    ],
    'view_preview_help' => [
        'Vorschau der Sammelmappe',
        'Preview of your collection',
    ],
    'block_exaport_used_layout' => [
        'Verwendetes Layout',
        'Used layout',
    ],
    'block_exaport_used_layout_body' => [
        'Ändern Sie das Layout, falls es Darstellungsprobleme gibt. Momentan wird es nur für die Seitenliste verwendet.',
        'Change the layout if you have some appearance problems. Right now it is used only for pages list.',
    ],
    'block_exaport_used_layout_moodle_bootstrap' => [
        'Karten-Layout',
        'Cards layout',
    ],
    'block_exaport_used_layout_clean_old' => [
        'Kachel-Layout (Alt - Unterstützung endet mit Version 4.6.7)',
        'Tiles layout (Old - ended of support from v4.6.7)',
    ],
    // === Navigation area settings.
    'settings_navigation_areas_heading' => [
        'Navigationsbereiche',
        'Navigation areas',
    ],
    'settings_enable_whyeportfolio_head' => [
        'Bereich "Warum ePortfolio" anzeigen',
        'Show "Why ePortfolio" area',
    ],
    'settings_enable_whyeportfolio_body' => [
        'Den Navigationsbereich "Warum ePortfolio" ein-/ausblenden.',
        'Show or hide the "Why ePortfolio" navigation area.',
    ],
    'settings_enable_resume_head' => [
        'Bereich "Mein Lebenslauf" anzeigen',
        'Show "My CV" area',
    ],
    'settings_enable_resume_body' => [
        'Den Navigationsbereich "Mein Lebenslauf" ein-/ausblenden.',
        'Show or hide the "My CV" navigation area.',
    ],
    'settings_enable_views_head' => [
        'Bereich "Meine Sammelmappen" anzeigen',
        'Show "My Collections" area',
    ],
    'settings_enable_views_body' => [
        'Den Navigationsbereich "Meine Sammelmappen" ein-/ausblenden.',
        'Show or hide the "My Collections" navigation area.',
    ],
    'settings_enable_shared_views_head' => [
        'Bereich "Geteilte Sammelmappen" anzeigen',
        'Show "Shared Collections" area',
    ],
    'settings_enable_shared_views_body' => [
        'Den Navigationsbereich "Geteilte Sammelmappen" ein-/ausblenden.',
        'Show or hide the "Shared Collections" navigation area.',
    ],
    'settings_enable_shared_categories_head' => [
        'Bereich "Geteilte Kategorien" anzeigen',
        'Show "Shared Categories" area',
    ],
    'settings_enable_shared_categories_body' => [
        'Den Navigationsbereich "Geteilte Kategorien" ein-/ausblenden.',
        'Show or hide the "Shared Categories" navigation area.',
    ],
    'settings_enable_importexport_head' => [
        'Bereich "Import/Export" anzeigen',
        'Show "Import/Export" area',
    ],
    'settings_enable_importexport_body' => [
        'Den Navigationsbereich "Import/Export" ein-/ausblenden.',
        'Show or hide the "Import/Export" navigation area.',
    ],
    'settings_enable_category_distribution_head' => [
        'Bereich "Struktur vorgeben" anzeigen',
        'Show "Preset structure" area',
    ],
    'settings_enable_category_distribution_body' => [
        'Den Navigationsbereich "Struktur vorgeben" ein-/ausblenden.',
        'Show or hide the "Preset structure" navigation area.',
    ],
    'settings_show_course_navbar_head' => [
        'Kurs-Navigationsleiste anzeigen',
        'Show course navigation bar',
    ],
    'settings_show_course_navbar_body' => [
        'Wenn aktiviert, wird die Moodle-Kurs-Navigationsleiste (Kurs, Teilnehmer/innen, Bewertungen usw.) auf ePortfolio-Seiten angezeigt. Deaktivieren für eine übersichtlichere Ansicht ohne Kurs-Tabs.',
        'When enabled, the Moodle course navigation bar (Course, Participants, Grades, etc.) is shown on ePortfolio pages. Disable to show a cleaner interface without course tabs.',
    ],
    'settings_items_display_defaults_heading' => [
        'Standarddarstellung der Eintragsliste',
        'Item list display defaults',
    ],
    'settings_items_display_defaults_description' => [
        'Legt Standardlayout und Standarddarstellung für Eintragslisten fest.',
        'Choose the default layout and presentation for item lists.',
    ],
    'settings_default_folderlayout' => [
        'Standarddarstellung in Ordnern',
        'Default folder display',
    ],
    'settings_default_folderlayout_description' => [
        'Zeigt Einträge als Kacheln oder in einer Detailtabelle an.',
        'Show items as tiles or in a details table.',
    ],
    'settings_default_folderlayout_details' => [
        'Details',
        'Details',
    ],
    'settings_default_folderlayout_tiles' => [
        'Kacheln',
        'Tiles',
    ],
    'settings_default_layout' => [
        'Standardlayout der Eintragsliste',
        'Default item list layout',
    ],
    'settings_default_layout_description' => [
        'Legt fest, ob die Einträge in hierarchischen Ordnern oder als flache Liste angezeigt werden.',
        'Whether the item list uses hierarchical folders or a flat list.',
    ],
    'settings_default_layout_flat' => [
        'Flach',
        'Flat',
    ],
    'settings_default_layout_folder' => [
        'Hierarchische Ordner',
        'Hierarchical folders',
    ],
    'settings_allow_item_list_layout_changes' => [
        'Änderungen am Layout der Eintragsliste erlauben',
        'Allow users to change the item list layout',
    ],
    'settings_allow_item_list_layout_changes_description' => [
        'Wenn diese Einstellung deaktiviert ist, werden die Layout-Optionen ausgeblendet und die beiden Standardwerte oben gelten für alle. Gespeicherte Einstellungen werden wieder verwendet, sobald Layout-Änderungen erlaubt sind.',
        'Turn this off to hide the layout controls and apply both defaults above to everyone. Saved choices take effect again when layout changes are allowed.',
    ],
    'settings_portfolio_display_editing_heading' => [
        'Anzeige und Bearbeitung des Portfolios',
        'Portfolio display and editing',
    ],
    'settings_show_item_intro_in_editor' => [
        'Kurzbeschreibung im Seiteneditor anzeigen',
        'Show short description in the Page editor',
    ],
    'settings_show_item_intro_in_editor_description' => [
        'Zeigt das Feld „Kurzbeschreibung“ beim Erstellen und Bearbeiten von Seiten an. Vorhandene Kurzbeschreibungen bleiben erhalten, wenn diese Einstellung deaktiviert ist.',
        'Show the Short description field when creating or editing Pages. Existing descriptions are kept when this setting is off.',
    ],
    'settings_allow_page_creation_from_file' => [
        'Seiten aus Dateien erstellen erlauben',
        'Allow creating Pages from files',
    ],
    'settings_allow_page_creation_from_file_description' => [
        'Zeigt im Menü „Erstellen“ die Option „Datei hochladen“ an. Nach dem Upload wird der Seiteneditor geöffnet.',
        'Show Upload a file in the Create menu. After uploading a file, users can continue in the Page editor.',
    ],
    'upload_a_file' => [
        'Datei hochladen',
        'Upload a file',
    ],
    'upload_one_file_required' => [
        'Wählen Sie genau eine Datei aus.',
        'Choose exactly one file.',
    ],
    'settings_hide_category_thumbnail' => [
        'Kategorie-Vorschaubilder ausblenden',
        'Hide category thumbnails',
    ],
    'settings_hide_category_thumbnail_description' => [
        'Blendet Kategorie-Vorschaubilder und die zugehörigen Upload-Felder aus. Vorhandene Bilder bleiben erhalten und werden wieder angezeigt, wenn diese Einstellung deaktiviert wird.',
        'Hide category thumbnails and their upload controls. Existing images are kept and reappear when this setting is disabled.',
    ],
    'areaisdisabled' => [
        'Dieser Bereich wurde von der Administration deaktiviert.',
        'This area has been disabled by the administrator.',
    ],
    'settings_export_settings_heading' => [
        'Export-Einstellungen',
        'Export settings',
    ],
    'settings_allow_portfolio_pdf_export' => [
        'Portfolio-PDF-Export erlauben',
        'Allow exporting portfolio PDFs',
    ],
    'settings_allow_portfolio_pdf_export_description' => [
        'Zeigt die Aktion zum PDF-Export in „Mein Portfolio“ und in geteilten Kategorien an.',
        'Show the Export PDFs action in My Portfolio and shared Categories.',
    ],
    'export_portfolio_pdfs' => [
        'PDFs exportieren',
        'Export PDFs',
    ],
    'export_portfolio_pdf_download' => [
        'PDFs zusammenführen und herunterladen',
        'Merge and download PDF',
    ],
    'portfolio_pdf_preview_count' => [
        'PDF-Anhänge in der Reihenfolge des Exports ({$a})',
        'PDF attachments in merge order ({$a})',
    ],
    'portfolio_pdf_preview_empty' => [
        'In der aktuellen Auswahl sind keine PDF-Anhänge vorhanden.',
        'There are no PDF attachments in the current selection.',
    ],
    'portfolio_pdf_preview_unavailable' => [
        'Einige Seiten oder Anhänge konnten nicht einbezogen werden.',
        'Some Pages or attachments could not be included.',
    ],
    'portfolio_pdf_selection_changed' => [
        'Die PDF-Auswahl hat sich geändert. Öffnen Sie die Vorschau erneut, um die aktuelle Liste zu sehen.',
        'The PDFs have changed. Open the preview again to see the updated list.',
    ],
    'portfolio_pdf_merge_failed' => [
        'Die PDFs konnten nicht zusammengeführt werden. Prüfen Sie, ob eine Datei passwortgeschützt ist oder ein nicht unterstütztes PDF-Format verwendet.',
        'The PDFs could not be merged. Check for password protection or unsupported PDF formats.',
    ],
    'settings_exaport_mysource' => [
        'Source ID',
        'Source ID',
    ],
    'settings_exaport_mysource_body' => [
        'Automatisch generierte ID dieser Exaport Installation. Diese kann nicht geändert werden',
        'Automatically generated ID of this Exaport installation. This ID can not be changed',
    ],
    'settings_exaport_wp_sso_url' => [
        'Url to WordPress SSO receiver',
        'Url to WordPress SSO receiver',
    ],
    'settings_exaport_wp_sso_url_body' => [
        'The url to server which is ready to recieve commands from exaport',
        'The url to server which is ready to recieve commands from exaport',
    ],
    'settings_exaport_wp_sso_passphrase' => [
        'WordPress SSO Passphrase',
        'WordPress SSO Passphrase',
    ],
    'settings_exaport_wp_sso_passphrase_body' => [
        'The Passphrase to connect with WordPress SSO receiver',
        'The Passphrase to connect with WordPress SSO receiver',
    ],
    'settings_exaport_wp_sso_enabled' => [
        'Enable WordPress SSO connection',
        'Enable WordPress SSO connection',
    ],
    'settings_exaport_wp_sso_enabled_body' => [
        'Enable WordPress connection. Options below must be configured',
        'Enable WordPress connection. Options below must be configured',
    ],
    'settings_exaport_wp_sso_error_no_url_configured' => [
        'First set up the "block_exaport/wp_sso_url" option',
        'First set up the "block_exaport/wp_sso_url" option',
    ],
    'settings_exaport_reload_settings_page' => [
        'Reload',
        'Reload',
    ],
    'settings_exaport_wp_sso_error_no_passphrase_registered' => [
        'The passphrase must be registered in the WordPress SSO server.',
        'The passphrase must be registered in the WordPress SSO server.',
    ],
    'settings_exaport_wp_sso_how_to_get_secret' => [
        'You need to register your "block_exaport/mysource" value into WordPress SSO server and get a secret code<br />Then you need to insert the secret code into field below and get the passphrase',
        'You need to register your "block_exaport/mysource" value into WordPress SSO server and get a secret code<br />Then you need to insert the secret code into field below and get the passphrase',
    ],
    'settings_exaport_wp_sso_url_to_get_secret' => [
        'Get the secret code',
        'Get the secret code',
    ],
    'settings_exaport_wp_sso_enter_secret_placeholder' => [
        'Enter the secret code',
        'Enter the secret code',
    ],
    'settings_exaport_wp_sso_request_passphrase_button' => [
        'Request the passphrase',
        'Request the passphrase',
    ],
    'settings_exaport_wp_sso_passphrase_ok' => [
        'The passphrase is configured',
        'The passphrase is configured',
    ],
    'settings_exaport_wp_sso_test_passphrase_button' => [
        'Test',
        'Test',
    ],
    'settings_exaport_wp_sso_remove_passphrase_button' => [
        'Remove the passphrase',
        'Remove the passphrase',
    ],
    'wp_exported_view' => [
        'Exportierte Sammelmapp',
        'Exported collection',
    ],
    'wp_exported_view_hidden_in_wp' => [
        'Exportiert, aber in Wordpress ausgeblendet',
        'Exported but hidden in your WordPress',
    ],
    'wp_exported_view_newer_than_wp' => [
        'WordPress-Sammelmappe ist älter als die Moodle-Sammelmappe',
        'WordPress collection version is older than Moodle version',
    ],
    'alwaysnotifywhenshare' => [
        'Immer benachrichtigen, wenn geteilt wird',
        'Always notify when sharing',
    ],
    'alwaysnotifywhenshare_description' => [
        'Bei einer Benachrichtigung werden alle berechtigten Empfänger/innen benachrichtigt. Die individuellen Einstellungen sind ausgeblendet und werden wieder verwendet, sobald diese Einstellung deaktiviert wird.',
        'When a sharing notification is triggered, notify all eligible recipients. Individual notification preferences are hidden and apply again when this setting is disabled.',
    ],

    // Category distribution.
    'exaport:distributecategories' => [
        'Kategorie-Verteilung verwalten',
        'Manage category distribution',
    ],
    'settings_category_distribution_heading' => [
        'Struktur vorgeben',
        'Preset structure',
    ],
    'settings_category_distribution_description' => [
        'Konfiguriere Starter-Vorlagen für kursverwaltete Kategorie- und Sammelmappenverteilung',
        'Configure starter templates for course-managed category and collection distribution',
    ],
    'site_category_distribution' => [
        'Kategorien für Kursteilnehmende erstellen',
        'Create Categories for students',
    ],
    'site_category_distribution_settings' => [
        'Kursübergreifende Kategorienverteilung',
        'Site-wide Category distribution',
    ],
    'site_category_distribution_open' => [
        'Einrichtung öffnen',
        'Open Category setup',
    ],
    'site_category_distribution_intro' => [
        'Verteilt eine private Kategorienstruktur an das Portfolio aller Personen, die aktiv als Teilnehmer/in in mindestens einem Kurs mit einem direkt hinzugefügten Exaport-Block eingeschrieben sind.',
        'Distribute a private Category structure to each eligible student’s portfolio. Students qualify if they are actively enrolled with the Moodle Student role in at least one course with a directly added Exaport block.',
    ],
    'site_category_distribution_preview' => [
        '{$a->students} berechtigte Teilnehmende in {$a->courses} Kursen. Laut Vorschau werden {$a->tocreate} Kategorien der obersten Ebene erstellt und {$a->skipped} übersprungen. Hat eine teilnehmende Person bereits eine Kategorie der obersten Ebene mit demselben Namen, überspringt Moodle den gesamten Zweig samt Unterkategorien. Moodle prüft die Einschreibungen bei der Ausführung erneut. Die Zahlen können sich daher ändern.',
        '{$a->students} eligible students across {$a->courses} courses. The preview estimates {$a->tocreate} top-level Categories to create and {$a->skipped} to skip. If a student already has a top-level Category with the same name, Moodle skips the entire branch, including its subcategories. Moodle rechecks student eligibility when the task runs, so these counts can change.',
    ],
    'site_category_distribution_preview_button' => [
        'Vorschau der Verteilung',
        'Preview distribution',
    ],
    'site_category_distribution_confirm' => [
        'Kategorien erstellen',
        'Create Categories',
    ],
    'site_category_distribution_preview_again' => [
        'Rufen Sie die Vorschau erneut auf, bevor Sie Kategorien erstellen.',
        'Preview the distribution again before creating Categories.',
    ],
    'site_category_distribution_queued' => [
        'Die Kategorienverteilung wurde in die Warteschlange gestellt. Das Ergebnis erscheint unter {$a}, nachdem Moodle die Aufgabe ausgeführt hat.',
        'Category distribution queued. The results will appear in {$a} after Moodle runs the task.',
    ],
    'site_category_distribution_queue_failed' => [
        'Die Kategorienverteilung konnte nicht in die Warteschlange gestellt werden.',
        'The Category distribution could not be queued.',
    ],
    'site_category_distribution_result' => [
        '{$a->created} Kategorienbäume erstellt, {$a->skipped} übersprungen, {$a->failed} fehlgeschlagen.',
        '{$a->created} Category trees created, {$a->skipped} skipped, {$a->failed} failed.',
    ],
    'site_category_distribution_current_template' => [
        'Aktuelle kursübergreifende Vorlage',
        'Current site-wide template',
    ],
    'site_category_template_starter_missing' => [
        'Die Starter-Vorlage ist nicht verfügbar.',
        'The starter template is unavailable.',
    ],
    'site_category_template_invalid_move' => [
        'Wählen Sie eine übergeordnete Kategorie außerhalb dieser Kategorie und ihrer Unterkategorien.',
        'Choose a parent outside this Category and its subcategories.',
    ],
    'site_category_template_duplicate_name' => [
        'Auf dieser Ebene gibt es bereits eine gleichnamige Kategorie.',
        'A Category with this name already exists at this level.',
    ],
    'site_category_template_conflicting_names' => [
        'Die Vorlage enthält gleichnamige Kategorien auf derselben Ebene. Benennen Sie eine davon um oder entfernen Sie sie vor der Verteilung.',
        'The template contains Categories with matching names at the same level. Rename or remove one before distributing.',
    ],
    'settings_starter_templates' => [
        'Starter-Vorlagen',
        'Starter Templates',
    ],
    'settings_starter_templates_description' => [
        'JSON-Array von Starter-Vorlagen für die Kategorie-Verteilung. Jede Vorlage muss "name" und "tree" (mit verschachtelten children) haben.',
        'JSON array of starter templates for category distribution. Each template must have "name" and "tree" (with nested children).',
    ],
    'settings_starter_view_templates' => [
        'Starter-Sammelmappen-Vorlagen',
        'Starter Collection Templates',
    ],
    'settings_starter_view_templates_description' => [
        'JSON-Array von Starter-Sammelmappen-Vorlagen. Jede Vorlage muss "name" und den technischen Schlüssel "views" (Array von Sammelmappen-Objekten mit name, description, share_to_teachers und optional notify_teachers) haben.',
        'JSON array of starter collection templates. Each template must have "name" and the technical key "views" (array of collection objects with name, description, share_to_teachers, and optional notify_teachers).',
    ],
    'category_distribution' => [
        'Struktur vorgeben',
        'Preset structure',
    ],
    'category_distribution_title' => [
        'Struktur vorgeben',
        'Preset structure',
    ],
    'category_distribution_description' => [
        'Kategorien- und Sammelmappenstrukturen an Teilnehmer/innen verteilen',
        'Manage and distribute category and collection structures to students',
    ],
    'starter_template_select' => [
        'Starter-Vorlage auswählen',
        'Select Starter Template',
    ],
    'no_starter_templates' => [
        'Es sind keine Starter-Vorlagen verfügbar.',
        'No starter templates are available.',
    ],
    'starter_template_load' => [
        'Vorlage laden',
        'Load Template',
    ],
    'starter_template_load_confirm' => [
        'Das Laden dieser Vorlage ersetzt die aktuelle Vorlage. Dies wirkt sich erst auf Teilnehmer/innen aus, wenn Sie verteilen. Fortfahren?',
        'Loading this template will replace the current template. This does not affect student categories until you distribute. Continue?',
    ],
    'starter_template_loaded' => [
        'Starter-Vorlage erfolgreich geladen',
        'Starter template loaded successfully',
    ],
    'current_template' => [
        'Aktuelle Kursvorlage',
        'Current Course Template',
    ],
    'template_empty' => [
        'Keine Vorlage definiert. Laden Sie eine Starter-Vorlage oder erstellen Sie Kategorien manuell.',
        'No template defined. Load a starter template or create categories manually.',
    ],
    'add_root_category' => [
        'Hauptkategorie hinzufügen',
        'Add Root Category',
    ],
    'add_category' => [
        'Kategorie hinzufügen',
        'Add Category',
    ],
    'add_subcategory' => [
        'Unterkategorie hinzufügen',
        'Add Subcategory',
    ],
    'rename_category' => [
        'Umbenennen',
        'Rename',
    ],
    'move_category' => [
        'Verschieben',
        'Move',
    ],
    'remove_from_template' => [
        'Aus Vorlage entfernen',
        'Remove from Template',
    ],
    'remove_from_template_confirm' => [
        'Diese Kategorie aus der Vorlage entfernen? Löscht keine Kategorien von Teilnehmer/innen.',
        'Remove this category from the template? This does not delete student categories.',
    ],
    'distribute_now' => [
        'Jetzt verteilen',
        'Distribute Now',
    ],
    'auto_distribute_on_enrolment' => [
        'Automatisch verteilen bei neuen Einschreibungen',
        'Auto-distribute on new enrolments',
    ],
    'distribution_in_progress' => [
        'Verteilung läuft...',
        'Distribution in progress...',
    ],
    'distribution_complete' => [
        'Verteilung abgeschlossen',
        'Distribution complete',
    ],
    'distribution_summary' => [
        'Verteilungs-Zusammenfassung',
        'Distribution Summary',
    ],
    'categories_created' => [
        'Kategorien erstellt: {$a}',
        'Categories created: {$a}',
    ],
    'categories_skipped' => [
        'Kategorien übersprungen (existieren bereits): {$a}',
        'Categories skipped (already exist): {$a}',
    ],
    'students_processed' => [
        'Teilnehmer/innen bearbeitet: {$a}',
        'Students processed: {$a}',
    ],
    'no_students_enrolled' => [
        'Keine Teilnehmer/innen in diesem Kurs eingeschrieben',
        'No students enrolled in this course',
    ],
    'no_template_to_distribute' => [
        'Keine Vorlage zu verteilen. Bitte erstellen oder laden Sie zuerst eine Vorlage.',
        'No template to distribute. Please create or load a template first.',
    ],
    'distribution_error' => [
        'Verteilungsfehler: {$a}',
        'Distribution error: {$a}',
    ],
    'category_name_required' => [
        'Kategoriename ist erforderlich',
        'Category name is required',
    ],
    'enter_parent_id' => [
        'Eltern-Kategorie-ID eingeben (0 für Wurzel)',
        'Enter parent category ID (0 for root)',
    ],
    'template_must_have_one_root' => [
        'Vorlage muss genau eine Wurzelkategorie haben',
        'Template must have exactly one root category',
    ],
    'move_category_select_parent' => [
        'Neue Elternkategorie auswählen',
        'Select new parent category',
    ],
    'move_to_root' => [
        'Zur Wurzel verschieben',
        'Move to root',
    ],
    'category_moved' => [
        'Kategorie erfolgreich verschoben',
        'Category moved successfully',
    ],
    'category_added' => [
        'Kategorie erfolgreich hinzugefügt',
        'Category added successfully',
    ],
    'category_renamed' => [
        'Kategorie erfolgreich umbenannt',
        'Category renamed successfully',
    ],
    'category_removed' => [
        'Kategorie aus Vorlage entfernt',
        'Category removed from template',
    ],
    'capability_required' => [
        'Sie haben keine Berechtigung zur Verwaltung von Strukturvorgaben',
        'You do not have permission to manage preset structure',
    ],
    'invalid_template_json' => [
        'Ungültiges Vorlagen-JSON-Format',
        'Invalid template JSON format',
    ],
    'share_to_teachers' => [
        'Umschalten: Geteilte Kategorie',
        'Toggle: Shared Category',
    ],
    'share_to_teachers_help' => [
        'Zukünftige Erstellungen dieser Kategorie werden diese Kategorien mit den Kurslehrenden dieses Kurses teilen',
        'Future creations of this category will share those categories to the course teachers of this course',
    ],
    'share_view_to_teachers' => [
        'Umschalten: Geteilte Sammelmappe',
        'Toggle: Shared Collection',
    ],
    'share_view_to_teachers_help' => [
        'Sammelmappen, die aus dieser Vorlage erstellt werden, mit den Kurslehrenden teilen.',
        'Share Collections created from this template with the course teachers.',
    ],
    'template_notify_teachers' => [
        'Lehrende benachrichtigen',
        'Notify teachers',
    ],
    'template_notify_teachers_help' => [
        'Kurslehrende erhalten eine Benachrichtigung, wenn Lernende in dieser geteilten Kategorie „Speichern und Benachrichtigung senden“ wählen.',
        'Notify the course teachers when a student chooses Save and notify on a Page in this shared Category.',
    ],
    'view_template_notify_teachers_help' => [
        'Kurslehrende erhalten eine Benachrichtigung, wenn Lernende in der geteilten Sammelmappe „Sammelmappe speichern und Benachrichtigungen senden“ wählen.',
        'Notify the course teachers when a student chooses “Save collection and send notifications” in the shared Collection.',
    ],
    'confirm_distribute_categories_title' => [
        'Verteilung bestätigen',
        'Confirm Distribution',
    ],
    'confirm_distribute_categories_body' => [
        'Sind Sie sicher, dass Sie die Kategoriestruktur an alle eingeschriebenen Teilnehmer/innen verteilen möchten? Dies erstellt Kategorien für Teilnehmer/innen, die diese noch nicht haben. Diese Aktion kann nicht rückgängig gemacht werden. Sobald verteilt, werden die Kategorien erstellt.',
        'Are you sure you want to distribute the category structure to all enrolled students? This will create categories for students who do not already have them. This action cannot be undone. Once distributed, the categories are created.',
    ],
    'confirm_distribute_views_title' => [
        'Verteilung bestätigen',
        'Confirm Distribution',
    ],
    'confirm_distribute_views_body' => [
        'Sind Sie sicher, dass Sie die Sammelmappenvorlagen an alle eingeschriebenen Teilnehmer/innen verteilen möchten? Dies erstellt Sammelmappen für Teilnehmer/innen, die diese noch nicht haben. Diese Aktion kann nicht rückgängig gemacht werden. Sobald verteilt, werden die Sammelmappen erstellt.',
        'Are you sure you want to distribute the collection templates to all enrolled students? This will create collections for students who do not already have them. This action cannot be undone. Once distributed, the collections are created.',
    ],
    'distribute' => [
        'Verteilen',
        'Distribute',
    ],
    'distribute_categories' => [
        'Kategorien verteilen',
        'Distribute Categories',
    ],
    'distribute_categories_now' => [
        'Kategorien jetzt verteilen',
        'Distribute Categories Now',
    ],
    // View distribution strings.
    'view_distribution' => [
        'Sammelmappen-Verteilung',
        'Collection Distribution',
    ],
    'view_distribution_description' => [
        'Verteilen Sie Sammelmappen-Vorlagen an Teilnehmer/innen. Sammelmappen helfen Teilnehmer/innen, ihre Arbeit zu präsentieren.',
        'Manage and distribute collection templates to students. Collections help students showcase their work.',
    ],
    'starter_view_template_select' => [
        'Starter-Sammelmappenvorlage auswählen',
        'Select Starter Collection Template',
    ],
    'current_view_template' => [
        'Aktuelle Sammelmappenvorlage',
        'Current Collection Template',
    ],
    'view_template_empty' => [
        'Keine Sammelmappen in der Vorlage. Fügen Sie eine Sammelmappe hinzu, um zu beginnen.',
        'No collection in template. Add a collection to get started.',
    ],
    'add_view' => [
        'Sammelmappe hinzufügen',
        'Add Collection',
    ],
    'rename_view' => [
        'Sammelmappe umbenennen',
        'Rename Collection',
    ],
    'remove_view' => [
        'Sammelmappe entfernen',
        'Remove Collection',
    ],
    'remove_view_confirm' => [
        'Sind Sie sicher, dass Sie diese Sammelmappe aus der Vorlage entfernen möchten? Dies löscht keine bestehenden Sammelmappen von Teilnehmer/innen.',
        'Are you sure you want to remove this collection from the template? This will not delete existing student collections.',
    ],
    'view_name_required' => [
        'Sammelmappenname ist erforderlich',
        'Collection name is required',
    ],
    'view_added' => [
        'Sammelmappe zur Vorlage hinzugefügt',
        'Collection added to template',
    ],
    'view_renamed' => [
        'Sammelmappe erfolgreich umbenannt',
        'Collection renamed successfully',
    ],
    'view_removed' => [
        'Sammelmappe aus Vorlage entfernt',
        'Collection removed from template',
    ],
    'distribute_views' => [
        'Sammelmappen verteilen',
        'Distribute Collections',
    ],
    'distribute_views_now' => [
        'Sammelmappen jetzt verteilen',
        'Distribute Collections Now',
    ],
    'auto_distribute_views_on_enrolment' => [
        'Sammelmappen automatisch bei neuen Einschreibungen verteilen',
        'Automatically distribute collections to new enrolments',
    ],
    'no_views_to_distribute' => [
        'Keine Sammelmappenvorlage zum Verteilen definiert',
        'No collection template defined to distribute',
    ],
    'views_created' => [
        'Sammelmappen erstellt: {$a}',
        'Collections created: {$a}',
    ],
    'views_skipped' => [
        'Sammelmappen übersprungen (existieren bereits): {$a}',
        'Collections skipped (already exist): {$a}',
    ],
    'my_shares' => [
        'Meine geteilten Inhalte',
        'My shares',
    ],
    'shared_with_me' => [
        'Mit mir geteilte Inhalte',
        'Shared with me',
    ],
    'settings_enable_my_shares_head' => [
        'Bereich "Meine geteilten Inhalte" anzeigen',
        'Show "My shares" area',
        '',
    ],
    'settings_enable_my_shares_body' => [
        'Den Navigationsbereich "Meine geteilten Inhalte" ein-/ausblenden.',
        'Show or hide the "My shares" navigation area.',
    ],
    'settings_enable_shared_with_me_head' => [
        'Bereich "Mit mir geteilte Inhalte" anzeigen',
        'Show "Shared with me" area',
    ],
    'settings_enable_shared_with_me_body' => [
        'Den Navigationsbereich "Mit mir geteilte Inhalte" ein-/ausblenden.',
        'Show or hide the "Shared with me" navigation area.',
    ],

    // === Item content blocks ===
    'mainsettings' => [
        'Haupteinstellungen',
        'Main settings',
    ],
    'metadata' => [
        'Metadaten',
        'Metadata',
    ],
    'addcontentblock' => [
        'Inhalt hinzufügen',
        'Add content',
    ],
    'addlinkblock' => [
        'Link hinzufügen',
        'Add link',
    ],
    'addfileblock' => [
        'Dateien/Medien hinzufügen',
        'Add files/media',
    ],
    'contentblockadded' => [
        'Inhalt wurde hinzugefügt.',
        'Content added.',
    ],
    'editcontentblock' => [
        'Inhalt bearbeiten',
        'Edit content',
    ],
    'deletecontentblock' => [
        'Inhalt löschen',
        'Delete content',
    ],
    'deletecontentblockconfirm' => [
        'Diesen Inhaltsblock löschen? Die zugehörigen Dateien werden ebenfalls endgültig gelöscht.',
        'Delete this content block? Its files will also be permanently deleted.',
    ],
    'deletecontentblockpendingconfirm' => [
        'Diesen Inhaltsblock entfernen? Die Entfernung wird erst beim Speichern der Seite wirksam. Abbrechen im Seitenformular verwirft die Entfernung.',
        'Remove this content block? The removal takes effect when you save the page. Cancel on the page form discards the removal.',
    ],
    'privacy:metadata:block_exaportitemblock' => [
        'Geordnete Inhalte eines Portfolioeintrags.',
        'Ordered content stored in a portfolio item.',
    ],
    'privacy:metadata:block_exaportitemblock:itemid' => [
        'Der Portfolioeintrag, der den Inhaltsblock enthält.',
        'The portfolio item containing the content block.',
    ],
    'privacy:metadata:block_exaportitemblock:type' => [
        'Der Typ des Inhaltsblocks.',
        'The type of content block.',
    ],
    'privacy:metadata:block_exaportitemblock:sortorder' => [
        'Die Position des Inhaltsblocks.',
        'The position of the content block.',
    ],
    'privacy:metadata:block_exaportitemblock:title' => [
        'Der optionale Titel des Inhaltsblocks.',
        'The optional content block title.',
    ],
    'privacy:metadata:block_exaportitemblock:content' => [
        'Der Text oder die Auswahl verknüpfter Informationen des Inhaltsblocks.',
        'The content block text or linked-information selection.',
    ],
    'privacy:metadata:block_exaportitemblock:contentformat' => [
        'Das Format des Inhaltsblocktexts.',
        'The format of the content block text.',
    ],
    'privacy:metadata:block_exaportitemblock:url' => [
        'Die URL eines Link-Inhaltsblocks.',
        'The URL stored in a link content block.',
    ],
    'privacy:metadata:block_exaportitemblock:timecreated' => [
        'Der Erstellungszeitpunkt des Inhaltsblocks.',
        'When the content block was created.',
    ],
    'privacy:metadata:block_exaportitemblock:timemodified' => [
        'Der letzte Änderungszeitpunkt des Inhaltsblocks.',
        'When the content block was last changed.',
    ],

    // === Item competences ===
    'competencessection' => [
        'Kompetenzen',
        'Competences',
    ],
    'addcompetences' => [
        'Kompetenzen hinzufügen',
        'Add competences',
    ],
    'collapsecomps' => [
        'Alle einklappen',
        'Collapse all',
    ],
    'previouslyassignedcompetences' => [
        'Bereits zugeordnete Kompetenzen',
        'Previously assigned competences',
    ],
    'unavailablecompetence' => [
        'Nicht verfügbare Kompetenz',
        'Unavailable competence',
    ],

    // === Sharing form ===
    'sharing_enable' => [
        'Teilen aktivieren',
        'Enable sharing',
    ],
    'sharing_enable_help' => [
        'Wenn das Teilen deaktiviert ist, kann niemand anderes auf diesen Inhalt zugreifen. Beim Speichern werden die aktuellen Personen- und Gruppenzuweisungen entfernt.',
        'When sharing is disabled, nobody else can access this content. Saving will remove the current people and group assignments.',
    ],
    'sharing_status_on' => [
        'Teilen aktiviert',
        'Sharing on',
    ],
    'sharing_status_off' => [
        'Teilen deaktiviert',
        'Sharing off',
    ],
    'sharing_disable_title' => [
        'Teilen deaktivieren?',
        'Disable sharing?',
    ],
    'sharing_disable_confirm' => [
        'Wenn Sie mit deaktivierter Freigabe speichern, wird der Zugriff widerrufen und die aktuellen Personen- und Gruppenzuweisungen werden entfernt.',
        'Saving with sharing disabled will revoke access and remove the current people and group assignments.',
    ],
    'sharing_external_heading' => [
        'Öffentlicher Link',
        'Public link',
    ],
    'sharing_internal_heading' => [
        'Personen und Gruppen',
        'People and groups',
    ],
    'sharing_email_heading' => [
        'E-Mail-Einladungen',
        'Email invitations',
    ],
    'sharing_audience' => [
        'Wer kann darauf zugreifen?',
        'Who can access this?',
    ],
    'sharing_everyone' => [
        'Alle mit einem Nutzerkonto',
        'Everyone with an account',
    ],
    'sharing_load_more_users' => [
        'Alle Nutzer/innen dieses Kurses laden …',
        'Load all users of this course …',
    ],
    'sharing_load_users_error' => [
        'Die Nutzerliste konnte nicht geladen werden. Bitte versuchen Sie es erneut.',
        'The user list could not be loaded. Please try again.',
    ],
    'sharing_users_not_ready' => [
        'Die Empfängerliste ist noch nicht vollständig geladen. Bitte warten Sie oder laden Sie die Seite neu, bevor Sie speichern.',
        'The recipient list is incomplete. Please wait for it to load, or reload the page before saving.',
    ],
    'sharing_load_groups_error' => [
        'Die Gruppenliste konnte nicht geladen werden. Bitte versuchen Sie es erneut.',
        'The group list could not be loaded. Please try again.',
    ],
    'sharing_groups_not_ready' => [
        'Die Gruppenauswahl ist noch nicht geladen. Bitte warten Sie oder versuchen Sie es erneut, bevor Sie speichern.',
        'The group selection is not ready. Please wait for it to load, or retry loading it before saving.',
    ],

    'exacompupdaterequired' => [
        'Exaport kann mit dem vorhandenen Exacomp nicht installiert oder aktualisiert werden. Bitte aktualisieren Sie zuerst den Exacomp-Code auf Version {$a} oder neuer und starten Sie das Moodle-Upgrade erneut. Exaport kann auch ohne Exacomp verwendet werden.',
        'Exaport cannot be installed or upgraded with the existing Exacomp. Please update the Exacomp code to version {$a} or later first, then retry the Moodle upgrade. Exaport can also be used without Exacomp.',
    ],
    'settings_disable_sharegroups_head' => [
        'Teilen mit Gruppen deaktivieren',
        'Disable sharing with groups',
    ],
    'settings_sharing_courses_with_block_only' => [
        'Beim Teilen nur Kurse mit hinzugefügtem Exabis-ePortfolio-Block auflisten',
        'Only list courses with an Exabis ePortfolio block when sharing',
    ],
    'other_shared_users_course' => [
        'Andere Nutzer/innen',
        'Other users',
    ],
    'settings_sharing_courses_with_block_only_description' => [
        'Beschränkt die Kursliste zur Empfängerauswahl auf eingeschriebene Kurse, in denen ein Exabis-ePortfolio-Block direkt hinzugefügt wurde (auch ausgeblendete Blöcke). Bestehende Empfänger/innen außerhalb dieser Kurse bleiben unter "Andere Nutzer/innen" bearbeitbar. Die globale Nutzersuche, bestehende Zugriffsrechte und "Alle mit einem Nutzerkonto" bleiben unverändert.',
        'Restrict the course list for selecting recipients to enrolled courses where an Exabis ePortfolio block has been added directly (including hidden blocks). Existing recipients outside those courses remain editable under "Other users". Global user search, existing access and "Everyone with an account" are unchanged.',
    ],
    'settings_disable_sharegroups_body' => [
        'Blendet Gruppenfreigaben für Kategorien, Einträge und Sammelmappen aus und deaktiviert vorhandene Gruppenzugriffe. Gespeicherte Gruppenzuordnungen werden nach erneutem Aktivieren wieder wirksam, sofern sie nicht geändert oder entfernt wurden. <a href="{$a}">Hier klicken, um vorhandene Gruppenfreigaben zu entfernen.</a>',
        'Hide group sharing for categories, items and collections and deactivate existing group access. Saved group assignments become active again when group sharing is re-enabled, unless they have been changed or removed. <a href="{$a}">Click here to remove existing group shares.</a>',
    ],
    'sharing_groups_disabled' => [
        'Gruppenfreigaben sind durch die Administration deaktiviert. Vorhandene Gruppenzuordnungen bleiben erhalten.',
        'Group sharing is disabled by the administrator. Existing group assignments are kept.',
    ],
    'delete_all_sharegroups' => [
        'Alle vorhandenen Gruppenfreigaben für Einträge, Kategorien und Sammelmappen entfernen? Die gespeicherten Gruppenzuordnungen werden gelöscht und nach erneutem Aktivieren nicht wiederhergestellt. Andere Freigabearten bleiben unverändert.',
        'Remove all existing group shares from items, categories and collections? Saved group assignments will be deleted and will not be restored when group sharing is re-enabled. Other sharing methods remain unchanged.',
    ],

    'settings_enable_copy_root_naming' => [
        'Kursbezogene Benennung kopierter Strukturen erlauben',
        'Allow course-based naming of copied templates',
    ],
    'settings_enable_copy_root_naming_description' => [
        'Aktiviert eine Kursoption, mit der beim Kopieren oder Wiederherstellen eines Kurses die erste Kategorie auf oberster Ebene der kopierten Vorlage nach dem Zielkurs benannt werden kann. Bestehende Portfolio-Kategorien und die Quellstruktur werden nicht verändert.',
        'Allow courses to rename the first root of their copied category template during course copy or restore. Existing portfolio categories and the source template are never changed.',
    ],
    'settings_copied_template_root_name' => [
        'Namensmuster für kopierte Strukturen',
        'Copied template root name pattern',
    ],
    'settings_copied_template_root_name_description' => [
        'Verwenden Sie {coursefullname} für den vollständigen Namen des Zielkurses. Ein leeres Muster verwendet Ausbildungsdokumente {coursefullname}. Namen werden auf die bestehende Grenze von 255 Zeichen gekürzt.',
        'Use {coursefullname} for the destination course’s full name. An empty pattern uses Ausbildungsdokumente {coursefullname}. Names are shortened to the existing limit of 255 characters.',
    ],
    'rename_root_on_copy' => [
        'Bei Kurskopie die erste Kategorie auf oberster Ebene der Vorlage nach dem Zielkurs benennen',
        'Name the first template root after the destination course when copying',
    ],
    'rename_root_on_copy_help' => [
        'Diese Option wird mit dem Kurs kopiert. Sie benennt nur die erste oberste Kategorie der neu kopierten Struktur um. Die aktuelle Struktur und bestehende Portfolio-Kategorien bleiben unverändert. Spätere Änderungen des Kursnamens haben keine automatische Wirkung.',
        'This option is copied with the course. Only the first top-level category of the newly copied template is renamed. The current template and existing portfolio categories remain unchanged. Later course name changes have no automatic effect.',
    ],
    'copy_root_naming_disabled' => [
        'Die automatische Benennung kopierter Strukturen ist durch die Administration deaktiviert.',
        'Automatic naming of copied templates is disabled by the administrator.',
    ],

    // Historical migration findings.
    'migrationissues' => ['Migrationsprobleme', 'Migration issues'],
    'migrationissuesintro' => ['Die beim Upgrade festgestellten Dateiprobleme können hier eingesehen werden. Der Verlauf bleibt auch nach einer Wiederherstellung erhalten und beschreibt nicht den aktuellen Dateizustand.', 'Review the file problems recorded during upgrade. This history remains after files are restored and does not describe current file health.'],
    'migrationissuesrecorded' => ['Dateien mit beim Upgrade festgestellten Problemen: {$a}.', 'Files with problems recorded during upgrade: {$a}.'],
    'migrationissueshelp' => ['Dies ist ein schreibgeschützter Verlauf der beim Upgrade festgestellten Dateiprobleme. Die Dateidatensätze wurden mit unverändertem Inhaltshash migriert. Fehlende oder beschädigte Bytes werden dadurch nicht repariert. Speicherzugriff reparieren oder die ursprünglichen Bytes aus einer geprüften Sicherung wiederherstellen; ein erneuter Migrationslauf ist nicht erforderlich. Der Verlauf bleibt erhalten und beschreibt nicht den aktuellen Dateizustand. Ein fehlendes Ziel zeigt an, dass der Kopiervorgang damals nicht abgeschlossen wurde oder kein Ziel aufgezeichnet ist.', 'This read-only history documents file problems observed during upgrade. File records were migrated with their content hashes preserved; missing or damaged bytes were not repaired. Repair storage access or restore the original bytes from a verified backup. No migration retry is needed. Findings remain as historical evidence and do not describe current file health. A missing destination means its record copy was not completed or no destination was recorded.'],
    'migrationissuessummary' => ['Erfasste Probleme: {$a->issues_recorded}. Betroffene Dateien: {$a->files_affected}. Betroffene Einträge: {$a->items_affected}.', 'Recorded findings: {$a->issues_recorded}. Affected files: {$a->files_affected}. Affected items: {$a->items_affected}.'],
    'migrationitemid' => ['Eintrags-ID', 'Item ID'],
    'migrationownerid' => ['Eigentümer-ID', 'Owner ID'],
    'migrationfileid' => ['Ursprüngliche Datei-ID', 'Original file ID'],
    'migrationdestinationid' => ['Migrierte Datei-ID', 'Migrated file ID'],
    'migrationcontenthash' => ['Erwarteter Inhaltshash', 'Expected content hash'],
    'migrationreason' => ['Grund', 'Reason'],
    'migrationfirstseen' => ['Erstmals festgestellt', 'First observed'],
    'migrationlastseen' => ['Zuletzt festgestellt', 'Last observed'],
    'migrationattempts' => ['Fehlerbeobachtungen', 'Failed observations'],
    'migrationtimecopied' => ['Dateidatensatz migriert', 'File record migrated'],
    'privacy:metadata:block_exaportmigissue' => ['Verlauf der bei der Migration festgestellten Dateiprobleme.', 'History of file problems observed during migration.'],
    'privacy:metadata:block_exaportmigissue:ownerid' => ['Eigentümer/in des betroffenen Eintrags.', 'Owner of the affected item.'],
    'privacy:metadata:block_exaportmigissue:itemid' => ['Betroffener Portfolio-Eintrag.', 'Affected portfolio item.'],
    'privacy:metadata:block_exaportmigissue:fileid' => ['Ursprünglicher Dateidatensatz.', 'Original file record.'],
    'privacy:metadata:block_exaportmigissue:destinationid' => ['Migrierter Dateidatensatz.', 'Migrated file record.'],
    'privacy:metadata:block_exaportmigissue:contenthash' => ['Erwarteter Inhaltshash zum Zeitpunkt der Migration.', 'Expected content hash at migration time.'],
    'privacy:metadata:block_exaportmigissue:reason' => ['Festgestelltes Problem mit den Dateiinhalten.', 'Observed file-content problem.'],
    'privacy:metadata:block_exaportmigissue:times' => ['Zeitpunkte der Beobachtung und Übertragung des Dateidatensatzes.', 'Observation and file-record migration timestamps.'],
    'privacy:metadata:block_exaportmigissue:attempts' => ['Anzahl fehlgeschlagener Beobachtungen.', 'Number of failed observations.'],
    'privacy:metadata:block_exaportmigissue:migrationversion' => ['Kennung der Migration.', 'Migration identifier.'],
    // Linked item content.
    'linkedcontentnotice' => [
        'Wählen Sie die anzuzeigenden Informationen. Änderungen an ausgewählten Informationen erscheinen auch in geteilten Einträgen. Neue Lebenslauf-Einträge und Badges werden nicht automatisch hinzugefügt.',
        'Choose the information to display. Changes to selected information also appear in shared items. New CV entries and badges are not added automatically.',
    ],
    'linkedcontentselectionrequired' => [
        'Wählen Sie mindestens ein verfügbares Feld, einen Lebenslauf-Eintrag oder ein erworbenes Badge.',
        'Select at least one available field, CV entry or earned badge.',
    ],
    'linkedcontentmissing' => [
        'Die ausgewählten Informationen sind nicht mehr verfügbar. Bearbeiten Sie diesen Inhaltsblock, um die Auswahl zu aktualisieren.',
        'The selected information is no longer available. Edit this block to update its selection.',
    ],
    'linkedbadgeissued' => ['Verliehen: {$a}', 'Awarded: {$a}'],
    'linkedbadgeexpires' => ['Gültig bis: {$a}', 'Expires: {$a}'],
    // Document-upload User tours.
    'uploadtour_create_name' => [
        'Exaport: Ein Dokument hochladen',
        'Exaport: Upload a document',
    ],
    'uploadtour_create_description' => [
        'Erklärt, wo Sie Dokumente hochladen und wie Sie eine Portfolio-Seite mit ihren Inhalten speichern.',
        'Explains where to upload documents and how to save a portfolio page with its content.',
    ],
    'uploadtour_title_title' => [
        'Ein Dokument hochladen',
        'Upload a document',
    ],
    'uploadtour_title_content' => [
        'Klicken Sie unter <strong>„Inhalt“</strong> auf <strong>„+“</strong> und wählen Sie <strong>„Datei“</strong>. Laden Sie Ihre Datei hoch und klicken Sie auf <strong>„Hinzufügen“</strong>. Wählen Sie zum Schluss <strong>„Speichern“</strong>.',
        'In <strong>“Content”</strong>, click <strong>“+”</strong> and choose <strong>“File”</strong>. Upload your file, click <strong>“Add”</strong>, then choose <strong>“Save and close”</strong> to keep the Page and its content.',
    ],
    'uploadtour_save_title' => [
        'Ihre Seite speichern',
        'Save your page',
    ],
    'uploadtour_save_content' => [
        'Geben Sie Ihrer Seite einen Titel und wählen Sie <strong>„Speichern“</strong>. Damit speichern Sie die Seite und ihre Inhalte. <strong>„Abbrechen“</strong> verwirft Ihre ungespeicherten Änderungen.',
        'Give your Page a title, then choose <strong>“Save and close”</strong> to save the Page and its content. <strong>“Cancel”</strong> discards unsaved changes.',
    ],
    'uploadtour_content_name' => [
        'Exaport: Dokumente unter Inhalt hinzufügen',
        'Exaport: Add documents through Content',
    ],
    'uploadtour_content_description' => [
        'Zeigt, wie Dokumente hinzugefügt und Inhaltsänderungen gespeichert werden.',
        'Shows how to add documents and save content changes.',
    ],
    'uploadtour_content_title' => [
        'Inhalte zu Ihrer Seite hinzufügen',
        'Add content to your page',
    ],
    'uploadtour_content_content' => [
        'Unter <strong>„Inhalt“</strong> fügen Sie Dokumente, Texte und Links hinzu. Änderungen werden erst mit der Seite gespeichert. <strong>„Abbrechen“</strong> in diesem Formular verwirft ungespeicherte Änderungen.',
        'Use <strong>“Content”</strong> for documents, text and links. Changes are saved only when you save the page. <strong>“Cancel”</strong> on this form discards unsaved changes.',
    ],
    'uploadtour_file_title' => [
        'Ein Dokument hochladen',
        'Upload a document',
    ],
    'uploadtour_file_content' => [
        'Wählen Sie <strong>„+“</strong> und anschließend <strong>„Datei“</strong>. Laden Sie Ihr Dokument hoch und wählen Sie <strong>„Übernehmen“</strong>, um zu diesem Formular zurückzukehren. <strong>„Speichern und schließen“</strong> speichert die Seite und ihre Inhalte.',
        'Choose <strong>“+”</strong>, then <strong>“File”</strong>. Upload your document and choose <strong>“Apply”</strong> to return to this form. Choose <strong>“Save and close”</strong> to save the page and its content.',
    ],
    'itemeditorinvalid' => [
        'Einige Änderungen an der Seite fehlen oder sind ungültig. Ihre Änderungen wurden nicht gespeichert.',
        'Some page changes are missing or invalid. Your changes have not been saved.',
    ],
    'itemeditorpendinghint' => [
        'Änderungen speichern',
        'Saving your changes',
    ],
    'itemeditorlocked' => [
        'Diese Seite kann nicht mehr bearbeitet werden. Ihre noch nicht gespeicherten Änderungen werden unten angezeigt; es wurde jedoch nichts gespeichert.',
        'This page can no longer be edited. Your pending changes are shown below, but nothing has been saved.',
    ],
    'itemeditorcontentlabel' => [
        'Hier den Hauptinhalt hinzufügen',
        'Add the main content here',
    ],
    'itemeditorapplychanges' => [
        'Änderungen übernehmen',
        'Apply changes',
    ],
    'itemeditorpendinghint_help' => [
        'Speichern Sie abschließend die Seite. Abbrechen verwirft ungespeicherte Änderungen.',
        'Save the page when you are finished. Cancel discards unsaved changes.',
    ],
];
