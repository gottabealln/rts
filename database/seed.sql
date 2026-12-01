-- Seed Data for Road To Success (RTS)
USE `rts_db`;

-- Seed Blogs / Insights
INSERT INTO `blogs` (`title`, `slug`, `excerpt`, `content`, `author`, `featured_image`, `published_at`, `is_featured`, `status`) VALUES
(
  'Federal Court Strikes Down the F-1 Duration of Status.',
  'federal-court-strikes-down-f1-duration-of-status-1',
  'On November 16, 2026, a federal judge in Boston struck down the rule that wou..',
  'On November 16, 2026, a federal judge in Boston struck down the proposed rule that would have replaced Duration of Status (D/S) with fixed admission periods for F-1 international students. Here is what students and recent graduates need to know for their academic and OPT planning.',
  'Mishika Khandelwal',
  'assets/images/insight-card.png',
  '2026-11-17',
  1,
  'published'
),
(
  'Federal Court Strikes Down the F-1 Duration of Status.',
  'federal-court-strikes-down-f1-duration-of-status-2',
  'On November 16, 2026, a federal judge in Boston struck down the rule that wou..',
  'Understanding how scientific career assessment and structured career planning help international graduates navigate changing visa and employment landscapes with confidence.',
  'Mishika Khandelwal',
  'assets/images/insight-card.png',
  '2026-11-17',
  1,
  'published'
),
(
  'Federal Court Strikes Down the F-1 Duration of Status.',
  'federal-court-strikes-down-f1-duration-of-status-3',
  'On November 16, 2026, a federal judge in Boston struck down the rule that wou..',
  'A practical guide for students evaluating degree pathways in India and overseas, aligning aptitude with long-term industry demand.',
  'Mishika Khandelwal',
  'assets/images/insight-card.png',
  '2026-11-17',
  1,
  'published'
),
(
  'Federal Court Strikes Down the F-1 Duration of Status.',
  'federal-court-strikes-down-f1-duration-of-status-4',
  'On November 16, 2026, a federal judge in Boston struck down the rule that wou..',
  'How working professionals can transition into high-growth roles through targeted upskilling, resume positioning, and expert counselling.',
  'Mishika Khandelwal',
  'assets/images/insight-card.png',
  '2026-11-17',
  1,
  'published'
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `excerpt` = VALUES(`excerpt`);

-- Seed Testimonials (Verified reviews from Road To Success / Anandhi Iyer)
INSERT INTO `testimonials` (`client_name`, `client_role`, `company_or_university`, `avatar_image`, `rating`, `quote`, `is_featured`, `display_order`, `status`) VALUES
(
  'Venkatraman J',
  'International Student',
  'Denmark Technical University, Denmark',
  NULL,
  5,
  'Mrs. Anandhi Iyer is an excellent career counsellor who will guide you throughout the process. I highly recommend RTS.',
  1,
  1,
  'published'
),
(
  'Nivedha Sathyanarayanan',
  'Engineering Graduate',
  'Top 50 Global University',
  NULL,
  5,
  'She helped me identify programs that genuinely matched my interests, narrow down universities, and shape my application to tell the best version of my story. I ended up with multiple acceptances and found a Top 50 university that laid the foundation for my career abroad.',
  1,
  2,
  'published'
),
(
  'Medha Iyer',
  'Study-Abroad Candidate',
  'International Admissions',
  NULL,
  5,
  'Applying to study abroad can be challenging and it’s often smart to seek external help. Mrs. Anandhi’s expertise helped me navigate every step from university selection to visa with personalised feedback that makes your application stand out.',
  1,
  3,
  'published'
),
(
  'Sangeetha Easwaran',
  'Study Abroad Mentorship',
  'International Admissions',
  NULL,
  5,
  'Ms. Anandhi has been a wonderful mentor. She is very professional and thorough in providing all the necessary details about universities and programs, taking personal care to guide students toward the right future and prepare for life abroad.',
  1,
  4,
  'published'
),
(
  'Ishwarya Sankar',
  'Undergraduate Student Pathway',
  'BA (Media, Communication & Psychology) Honors',
  NULL,
  5,
  'An excellent career guidance counselling session before choosing BA (Media, Communication & Psychology) Honors—aligning academic interests with long-term ambitions to pursue a Master’s degree abroad.',
  1,
  5,
  'published'
);

-- Seed Services (6 authentic RTS service tiles)
INSERT INTO `services` (`title`, `slug`, `description`, `icon_path`, `cta_label`, `cta_type`, `display_order`, `is_active`) VALUES
('Scientific Career Assessment & Personalised Career Mapping', 'career-assessment-mapping', 'Discover your strengths, interests and aptitude. Make informed choices about subjects, courses and careers.', 'assets/icons/target-bullseye.svg', 'Know More', 'assessment', 1, 1),
('Overseas Education Counselling', 'overseas-education-counselling', 'Explore global universities, choose the right course and country, and receive end-to-end admission guidance.', 'assets/icons/job-share-dark.svg', 'Know More', 'counselling', 2, 1),
('IELTS Training', 'ielts-training', 'Build your English proficiency with structured IELTS preparation, expert guidance and practice sessions.', 'assets/icons/puzzle.svg', 'Know More', 'counselling', 3, 1),
('College & Higher Education Guidance', 'college-higher-education', 'Navigate undergraduate and higher education choices with clarity, confidence and personalised support.', 'assets/icons/target-bullseye.svg', 'Know More', 'counselling', 4, 1),
('Professional Upskilling', 'professional-upskilling', 'Enhance your skills and career prospects through flexible online learning opportunities for working professionals.', 'assets/icons/job-share-dark.svg', 'Know More', 'counselling', 5, 1),
('Online Degrees', 'online-degrees', 'Explore flexible UGC-entitled online UG, PG, and MBA degree programmes from top-ranked colleges in India and abroad for working professionals—matched to your career goals and schedule.', 'assets/icons/puzzle.svg', 'Explore Online Degrees', 'counselling', 6, 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `description` = VALUES(`description`), `cta_label` = VALUES(`cta_label`);

-- Seed FAQs (7 items, #2 open by default)
INSERT INTO `faqs` (`question`, `answer`, `is_open_default`, `display_order`, `is_active`) VALUES
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 0, 1, 1),
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 1, 2, 1),
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 0, 3, 1),
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 0, 4, 1),
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 0, 5, 1),
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 0, 6, 1),
('How do international students get a job in the USA?', 'Knowing how to get a job in the USA after graduation comes down to combining the right skills, resume strategy, and interview preparation. With NetBounce, candidates get expert guidance and access to opportunities that lead to real placements.', 0, 7, 1);

-- Seed Stats
INSERT INTO `stats` (`stat_value`, `stat_label`, `display_order`, `is_active`) VALUES
('5+', 'Year Of experience', 1, 1),
('5K+', 'Candidates Placed', 2, 1),
('360+', 'Partner Companies', 3, 1),
('12+', 'Countries Covered', 4, 1);

-- Seed Partner Logos
INSERT INTO `partner_logos` (`company_name`, `logo_image`, `logomark_image`, `display_order`, `is_active`) VALUES
('Logoipsum', 'assets/icons/partner-logotype.svg', 'assets/icons/partner-logomark.svg', 1, 1),
('LOQO', 'assets/icons/partner-logo-2.svg', NULL, 2, 1),
('Logoipsum', 'assets/icons/partner-logotype.svg', 'assets/icons/partner-logomark.svg', 3, 1),
('LOQO', 'assets/icons/partner-logo-2.svg', NULL, 4, 1),
('Logoipsum', 'assets/icons/partner-logotype.svg', 'assets/icons/partner-logomark.svg', 5, 1),
('LOQO', 'assets/icons/partner-logo-2.svg', NULL, 6, 1);

-- Seed Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Road To Success'),
('contact_email', 'contact@roadtosuccess.co.in'),
('contact_phone', '+91 9633566773'),
('copyright_text', 'Copyright © 2026. Road To Success, all right reserved'),
('facebook_url', '#contact'),
('instagram_url', '#contact'),
('linkedin_url', '#contact'),
('youtube_url', '#contact')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
