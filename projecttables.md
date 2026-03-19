Project Tables
==============
Database Structure for the Media Directory

<!-- 1. stakeholders
This is the master table.
Fields
• stakeholder_id (PK)
• stakeholder_type_id (FK stakeholder db)
• official_name (string)
• short_name (string)
• logo (string)
• year_established (date)
• registration_status (string)
• registration_number (string)
• description (text)
• mission (text)
• vision (text)
• physical_address (string)

• province (string)
• district (string)
• sector (string)
• website (string)
• email (string)
• phone (string)
• social_media_links (string)
• status (active/inactive)
• date_created -
• last_updated
-> timestamps -->

<!-- 2. stakeholder_types
Examples: (Media House / Outlet, Media Association, Regulatory Institution, Self-Regulatory Body,
Training Institution, Development Partner, Government Institution, Civil Society Organisation, Professional Network)
Fields
• stakeholder_type_id (id)
• stakeholder_type_name (string)
• description (text)
-> timestamps -->

<!-- 3. media_houses
For stakeholder records classified as media outlets.
Fields
• media_house_id (PK)
• stakeholder_id (FK on stakeholder db)
• media_category (enum) (radio, TV, print, online, multimedia, community)
• ownership_type (enum) (public, private, faith-based, community, non-profit)
• broadcast_scope (enum) (national, provincial, district, local, international)
• primary_language (string)
• secondary_languages (string)
• editorial_focus (text)
• licence_status (enum) (valid, expired)
• licence_issuer (text)
• licence_expiry_date (date)
• audience_size_estimate (string)
• newsroom_size (integer)
• year_started_operations (date)
-> timestamps -->

<!-- 4. media_associations
Fields
• association_id (PK)
• stakeholder_id (FK for stakeholder)
• membership_type (enum)
• target_group (string)
• area_of_work (string)
• number_of_members (int)
• services_offered (enum)
-> timestamps -->

<!-- 5. institutions
For coordinating/regulating bodies and training institutions.
Fields
• institution_id (PK)
• stakeholder_id (FK on stakeholder)
• institution_role (string)
• legal_mandate (text)
• jurisdiction (text)
• services_provided (text)
-> timestamps -->

<!-- 6. development_partners
Fields
• partner_id (PK)
• stakeholder_id (FK on stakeholder)
• partner_type (string)
• thematic_focus (string)
• support_type (string)
• operational_period (string)
• geographic_scope (string)
-> timestamps -->

<!-- B. People and contact tables
7. contacts
Fields
• contact_id (PK)
• stakeholder_id (FK on stakeholder)
• full_name (string)
• position_title (string)
• phone (string)
• email (string)
• preferred_contact (string)
• status (enum) (active, inactive)
-> timestamps -->

<!-- 8. journalists_profiles
Optional if the portal later includes professional profiles.
Fields
• journalist_id (PK)
• full_name (string)
• gender (enum) (Male, Female, Other)
• date_of_birth_optional (date)
• media_house_id (FK on media_house)
• role (string)
• accreditation_status (enum) (active, inactive)
• press_card_number (string)
• specialization (text)
• province (string)
• district (string)
• disability_inclusion_info_optional (text)
• bio (text)
• profile_photo (string)
• public_visibility_status (enum) (active, inactive)
-> timestamps -->

<!-- C. Thematic and content classification
9. themes
Examples names:
 (Legal Framework, Professionalism, Media Freedom, Well-being, Solidarity, Gender, Disability Inclusion, Media Literacy, AI and Digital Transformation)
 
Fields (themes_db)
• theme_id (PK)
• theme_name (string)
• description (text)
-> timestamps -->

<!-- 10. stakeholder_themes
Many-to-many relationship.
Fields (stakeholder_themes db)
• stakeholder_theme_id (PK)
• stakeholder_id (FK on stakeholder db)
• theme_id (FK on themes db)
-> timestamps -->

<!-- D. Documents and events
11. documents
Fields(document)
• document_id (PK)
• title (string)
• document_type (enum) (paper, electronic)
• summary (text)
• file_path (string)
• publication_date (date)

• authoring_organisation (string)
• stakeholder_id_optional (FK on stakeholder db)
• theme_id (FK on theme db)
• keywords (json)
• language (string)
• access_level (string)
• date_uploaded (date)
• uploaded_by (FK on users)
-> timestamps -->

<!-- 12. events
Fields (event db)
• event_id (PK)
• title (string)
• description (text)
• event_type (enum)
• venue (string)
• district (string)
• start_date (date)
• end_date (date)
• organiser_stakeholder_id (FK on stakeholder)
• contact_person (string)
• registration_link (string)
• visibility_status (enum) (active, inactive)
• event_report_document_id_optional (string)
-> timestamps -->

<!-- 13. achievements
Fields (achievements db)
• achievement_id (PK)
• title (string)
• description (text)
• year (date)
• stakeholder_id (FK on stakeholder)
• --category (string)
• evidence_document_id (string)
• photo_url (string)
-> timestamps -->

<!-- E. Users and workflow
14. users
Fields(users db)
• user_id (PK)
• stakeholder_id_optional (FK)
• full_name (string)
• username (string)
• email (string)
• password (string)
• role_id (string)
• status (enum) (active, inactive)
• last_login (datetime)
-> timestamps -->

15. roles
Examples (mostly to be registered in filament spatie permissions)
• Super Admin (Whole system Manager)
• ARJ Admin (Manages ARJ Data) ?
• Content Editor(Manages Posts only) ?
• Validator ??
• Stakeholder Contributor(Manages stakeholders) ? 
• Public User ??

Fields
• role_id (PK)
• role_name (string)
• description (text)
-> timestamps

16. audit_logs
Fields (audit_log db)
• log_id (PK)
• user_id (FK on users table)
• action_type (string)
• table_name (string)
• record_id (string)
• action_timestamp (timestamp)
• old_value (string)
• new_value (string)
• ip_address (string)
-> timestamps

<!-- 4. Database Structure for Planning Module
Add the following tables.
Tablename: sector_priorities
This links activities to NST2 priorities.
Fields:
• priority_id (PK)
• priority_name (string)
• sector (Governance) (string)
• sub_sector (string)
• description (text)
• reference_document (string)
-> timestamps

(Example records:
priority_id priority_name
1 	    Strengthening media professionalism
2 	    Improving media viability
3 	    Promoting freedom of expression
4 	    Citizen participation in governance
5 	    Media literacy
) -->

<!-- Table: stakeholder_plans
Fields:
• plan_id (PK)
• stakeholder_id (FK on stakeholder table)
• year (date)
• strategic_objective (string)
• related_priority_id (FK to related_strategy db)
• description (text)
• planned_budget: decimal(15, 2)
-> timestamps -->

<!-- Table: indicators
Fields:
• indicator_id (PK)
• indicator_name (string)
• indicator_type (output/outcome)
• unit_of_measure (text)
• description (text)
• related_priority_id: decimal(15, 2)
• date_submitted (date)
• status (enum) (draft/approved)
-> timestamps -->

<!-- Table: planned_activities
Fields:
• activity_id (PK)
• plan_id (FK on plan table)
• activity_title (string)
• description (text)
• start_date (date)
• end_date (date)
• location (string)
• expected_output (string)
• responsible_unit (string)
• budget: decimal (15, 2)
-> timestamps -->

<!-- Table: activity_indicators
Fields:
• activity_indicator_id (PK)
• activity_id (FK on activity db)
• indicator_id (FK on indicator db)
• baseline (string)
• target_value (string)
• current_value (string)
• reporting_frequency (string)
-> timestamps -->

<!-- Table: progress_reports
Fields:
• report_id (PK)
• activity_id (FK on activity db)
• reporting_period (string)
• progress_description (text)
• achieved_value (string)
• evidence_document (string)
• date_submitted (datetime)
-> timestamps -->

---

<!-- Data Structure for SSP Monitoring
Add the following tables.
Table: ssp_outcomes
Fields:
• outcome_id (PK)
• outcome_title (string)
• description (text)
• reference_document (string)
->timestamps -->

<!-- Table: ssp_outputs
Fields:
• output_id (PK)
• outcome_id  (FK for ssp_outcomes db)
• output_title (string)
• description (text)
->timestamps -->

<!-- Table: ssp_interventions
Fields:
• intervention_id (PK)
• output_id (FK for ssp_outputs)
• intervention_title (string)
• description (text)
• lead_institution (string)
• partner_institutions (string)
->timestamps -->

<!-- Table: ssp_indicators
Fields:
• indicator_id (PK)
• output_id (FK for ssp_outputs)
• indicator_name (string)
• unit_of_measure (string)
• baseline (string)
• target_2029 (string)
• reporting_frequency (string)
->timestamps -->


<!-- ** Tables from contact **

ANNEX C: MINIMUM DATA FIELDS (TEMPLATES)

C1. Organisation Profile – Minimum Fields

• id (PK)
• Unique ID (string) (system-generated)
• Organisation name (string) ->required
• Category (string) (media house/association/CSO/academia/government/partner/investor/service provider)
• Media type (string) (if applicable): print/radio/TV/online/production/community/etc.
• Ownership type (string) (public/private/non-profit/faith-based/etc.)
• Year established (date) (if known)
• Coverage area (national/province/district) (string)
• Physical address (district, sector) (string)
• Contacts (email, phone) – with visibility settings (string)
• Website and social media links (string)
• Short description (250–500 words) (text)
• Key services/programmes (optional) (text)
• Verification status (enum) (draft/verified) and last updated date
->timestamps -->

<!-- C2. Programme/Project Entry – Minimum Fields
• id (PK)
• Programme title (string)
• Implementer/Lead institution (string)
• Partners (string)
• Start date – end date (date)
• Status (enum) (planned/ongoing/completed)
• Geographic coverage (string)
• Themes/tags (string)
• Objectives (short) (text)
• Key outputs and outcomes (text)
• Links to evidence (reports/documents) (string)
->timestamps -->

<!-- C3. Document Record – Minimum Fields
• id (PK)
• Document title (string)
• Category (law/policy/guideline/report/research/training/toolkit/etc.) (string)
• Issuer/author (string)
• Publication year (date)
• Language (string)
• Tags/themes (string)
• Short summary/abstract (80–200 words) (text)
• File upload (PDF/DOCX/other) and version (string)
->timestamps

** End ** -->