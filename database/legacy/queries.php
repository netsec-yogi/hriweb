<?php

/*
| Legacy → new mapping queries for `php artisan hri:import-legacy-db`.
|
| Column names are taken from the legacy webadmin INSERT/UPDATE statements in OLD_code.
| Entries marked VERIFY were inferred: the legacy SQL for talks lives in
| /usr/src/_includes/functions.inc.php, which is not part of the code copy.
| Run `php artisan hri:import-legacy-db --check` first; it compares these against the live schema.
*/

return [
    'disciplines' => 'SELECT discipline_id AS legacy_id, discipline_name AS name, discipline_name_hi AS name_hi FROM discipline',
    'designations' => 'SELECT designation_id AS legacy_id, designation_name AS name, designation_name_hi AS name_hi, designation_rank AS `rank`, designation_parent AS parent FROM designation',
    'affiliations' => 'SELECT aff_id AS legacy_id, aff_name AS name, aff_name_hi AS name_hi, aff_acronym AS acronym, place, country FROM affiliation',
    'people' => 'SELECT p.id AS legacy_id, p.first_name, p.middle_name, p.last_name, p.first_name_hi, p.middle_name_hi, p.last_name_hi, p.gender,
                    p.email, p.email2, p.phone_off1 AS phone_office, p.phone_off2 AS phone_office2, p.room_no, p.personal_site, p.research_area, p.interest_area
                 FROM people p',
    // Residential phone numbers (phone_res1/2) and fax are deliberately NOT migrated (data minimisation, DPDP Act 2023).
    'positions' => 'SELECT people_id, discipline_id, designation_id, subgp_id AS subgroup, current_aff_id AS affiliation_id,
                       start_date, till_date AS end_date, start_year, till_year, current_status FROM people_status',
    'publications' => 'SELECT publication_id AS legacy_id, pub_title AS title, journal_name AS journal, COALESCE(NULLIF(link_url, ""), arxiv_url) AS url,
                          arxiv_id, preprint_pub, nat_intl, journal_book_conf_proc, pub_year AS year FROM publications',
    'publication_authors' => 'SELECT publication_id, author_hri, author_others, discipline_id, top5, author_belong_hri FROM pub_authors_link',
    'news' => 'SELECT news_id AS legacy_id, news_title AS title, news_content, news_content2, news_date, url, current_archive, awards_other FROM news',
    'tenders' => 'SELECT tender_id AS legacy_id, ref_no, tender_category, tender_content, file_path, tender_sub_date, tender_sub_time,
                     tender_open_date, tender_open_time, tender_ext_sub_date, tender_ext_sub_time, current_archive, visibility FROM tenders',
    'meetings' => 'SELECT id AS legacy_id, meeting_name AS name, meeting_name_hi AS name_hi, school_workshop_conf_meeting AS kind,
                      national_international AS scope, description, meeting_url AS url, start_date, end_date FROM meetings',
    'meeting_disciplines' => 'SELECT meeting_id, discipline_id FROM meetings_discipline_subgp', // VERIFY column names
    // VERIFY: talks joins (speakers, affiliation, category) inferred from column references in the legacy code.
    'talks' => 'SELECT t.talk_id AS legacy_id, t.talk_title AS title, t.talk_title_hi AS title_hi, t.talk_date, t.talk_time, t.tentative_period,
                   s.first_name AS speaker_first, s.middle_name AS speaker_middle, s.last_name AS speaker_last, a.aff_name AS affiliation, a.aff_id AS aff_legacy_id,
                   c.talk_category_id, c.discipline_id, c.subgp_id
                FROM talks t
                LEFT JOIN talks_speaker_affiliation tsa ON tsa.talk_id = t.talk_id
                LEFT JOIN speakers s ON s.speaker_id = tsa.speaker_id
                LEFT JOIN affiliation a ON a.aff_id = tsa.aff_id
                LEFT JOIN talk_category_discipline_subgps c ON c.talk_id = t.talk_id',
    // VERIFY: legacy talk_category ids → new series keys.
    'talk_category_map' => [1 => 'seminar', 2 => 'colloquium', 3 => 'foundation-day', 4 => 'triveni', 5 => 'mehta', 6 => 'harish-chandra'],

    // Expected columns per legacy table, used by --check.
    'expected' => [
        'people' => ['id', 'first_name', 'middle_name', 'last_name', 'email', 'phone_off1', 'room_no', 'research_area'],
        'people_status' => ['people_id', 'discipline_id', 'designation_id', 'current_status'],
        'designation' => ['designation_id', 'designation_name', 'designation_rank'],
        'discipline' => ['discipline_id', 'discipline_name'],
        'affiliation' => ['aff_id', 'aff_name'],
        'publications' => ['publication_id', 'pub_title', 'journal_name', 'pub_year', 'preprint_pub'],
        'pub_authors_link' => ['publication_id', 'author_hri', 'top5', 'author_belong_hri'],
        'news' => ['news_id', 'news_title', 'news_date', 'current_archive'],
        'tenders' => ['tender_id', 'ref_no', 'tender_content', 'tender_sub_date'],
        'meetings' => ['id', 'meeting_name', 'start_date'],
        'talks' => ['talk_id', 'talk_title', 'talk_date'],
        'talks_speaker_affiliation' => ['talk_id', 'speaker_id', 'aff_id'],
        'speakers' => ['speaker_id', 'first_name', 'last_name'],
        'talk_category_discipline_subgps' => ['talk_id', 'talk_category_id', 'discipline_id', 'subgp_id'],
    ],
];
