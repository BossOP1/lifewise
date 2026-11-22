<?php
declare(strict_types=1);

/** @var array $content */
/** @var array $media */

const CONSULTATION = '/consultation/';
const BOOKING_URL = 'https://calendar.app.google/5n9wDKtq5xVkgTA79';
const CONTACT_EMAIL = 'connect@lifewisetx.com';
const PHONE_DISPLAY = '817.602.8520';
const TEXT_HREF = 'sms:+18176028520';
const PROFESSIONAL_MAIL = 'mailto:' . CONTACT_EMAIL . '?subject=Professional%20inquiry';
const CONSULT_LABEL = 'Schedule a Complimentary Consultation';

$areas = [
    [
        'num' => '01', 'href' => '/anxiety-and-depression/', 'title' => 'Individual Counseling',
        'desc' => 'Support for anxiety, depression, chronic stress and difficult life challenges.',
        'media' => 'home-card-individual', 'badge' => 'Individualized Support',
        'tags' => ['Worry & Panic', 'Burnout', 'Low Mood', 'Overwhelm'],
    ],
    [
        'num' => '02', 'href' => '/neurodivergence/', 'title' => 'Neurodivergent and LGBTQIA+ Affirming Care',
        'desc' => 'Affirming counseling that respects your identity, embraces neurodiversity, and supports your individual experiences without judgment.',
        'media' => 'home-card-affirming', 'badge' => 'Identity and Acceptance',
        'tags' => ['ADHD', 'Neurodiversity', 'Identity Exploration', 'Self Acceptance'],
    ],
    [
        'num' => '03', 'href' => '/trauma/', 'title' => 'Trauma and PTSD',
        'desc' => 'Addressing the lasting effects of trauma through understanding, processing, and practical strategies for recovery.',
        'media' => 'home-card-trauma', 'badge' => 'Trauma Informed Care',
        'tags' => ['Trauma Responses', 'PTSD', 'Hypervigilance', 'Emotional Regulation'],
    ],
    [
        'num' => '04', 'href' => '/relationships/', 'title' => 'Relationships and Life Challenges',
        'desc' => 'Counseling focused on communication, recurring conflict, emotional connection, and healthier relationship patterns.',
        'media' => 'home-card-relationships', 'badge' => 'Relationship Support',
        'tags' => ['Communication', 'Conflict Resolution', 'Attachment', 'Trust'],
    ],
];

/** Services dropdown in the main navigation (client-specified list and order). */
$navServices = [
    ['/anxiety-and-depression/', 'Anxiety and Depression'],
    ['/neurodivergence/', 'ADHD and Neurodivergence'],
    ['/trauma/', 'Trauma and PTSD'],
    ['/trauma/', 'First Responders and Veterans'],
    ['/relationships/', 'Relationships and Life Challenges'],
    ['/lgbtq-affirmative-support/', 'LGBTQIA+ Affirming'],
];

$homeReflections = [
    [
        'title' => 'Why Counselors Need Therapy Too', 'date' => 'OCTOBER 2026', 'readTime' => '4 MIN READ',
        'author' => 'Clinical Practice Note', 'category' => 'COUNSELOR WELLNESS',
        'desc' => 'The importance of secondary trauma awareness, emotional sustainability, and walking the walk as helping professionals.',
        'image' => '/images/reflection-counseling.jpeg', 'href' => '/2026/10/01/why-counselors-need-therapy-too/',
    ],
    [
        'title' => 'We Create Our Identity', 'date' => 'SEPTEMBER 2026', 'readTime' => '5 MIN READ',
        'author' => 'Identity & Boundaries', 'category' => 'IDENTITY & BOUNDARIES',
        'desc' => 'Navigating family roles, establishing healthy boundaries, and shedding old narratives to build a grounded sense of self.',
        'image' => '/images/reflection-identity.jpeg', 'href' => '/2026/09/24/we-created-our-identity/',
    ],
    [
        'title' => 'Sitting With Discomfort & Mindfulness', 'date' => 'SEPTEMBER 2026', 'readTime' => '6 MIN READ',
        'author' => 'Somatic Regulation', 'category' => 'EMOTIONAL REGULATION',
        'desc' => 'Understanding how somatic mindfulness and nervous system soothing help us weather life’s harder emotional seasons.',
        'image' => '/images/reflection-mindfulness.jpeg', 'href' => '/2026/09/17/wet-socks-sitting-with-discomfort/',
    ],
];

/*
 * Care team. `tier` groups the team page; `format` is the team card line and
 * `profileFormat` the line on the person's own page; `profileImage` overrides
 * the photo on the profile page; `home` puts the person on the homepage team row.
 */
$teamTiers = [
    'lpc' => ['Licensed Professional Counselors (LPCs)', 'Fully licensed counseling professionals.'],
    'associate' => ['Licensed Professional Counselor Associates (LPC Associates)', 'Provisionally licensed counselors practicing under the supervision of a board approved LPC Supervisor.'],
    'intern' => ['Graduate Counseling Interns', 'Graduate students completing supervised clinical training as part of their counseling degree programs.'],
    'other' => ['Other Providers', 'Professionals offering specialized services in collaboration with LifeWise.'],
    'facilitator' => ['Program Facilitators', 'Team members involved in facilitating programs, groups, and other designated services.'],
    'leadership' => ['Leadership and Administration', 'Team members responsible for clinical leadership, operations, and administrative support.'],
];

/*
 * Photos and tier structure follow the client's current team page (lifewisetx.com/careteam/).
 * `link` sends a card to an external site instead of a profile page; a card with
 * neither `path` nor `link` is shown without a link (profile not published yet).
 */
$providers = [
    ['path' => '/stacy/', 'tier' => 'lpc', 'home' => true, 'name' => 'Stacy Hixon', 'credentials' => 'MA, LPC-S, CCTP, FRTP', 'role' => 'Clinical Director', 'homeRole' => 'LPC-S, CCTP, FRTP, Clinical Director', 'pronouns' => 'she/her', 'format' => 'In North Fort Worth & Virtual Telehealth Across Texas', 'profileFormat' => 'Virtual Across Texas and In Person in North Fort Worth', 'image' => '/images/team/stacy-hixon.jpg', 'note' => 'Trauma informed counseling grounded in clinical experience, genuine connection, and an understanding of the complexities of human behavior.', 'tags' => ['Trauma & PTSD', 'First Responders & Veterans', 'Adults & Couples', 'Neurodivergent and LGBTQIA+']],
    ['path' => '/martha-sharpe/', 'tier' => 'associate', 'home' => true, 'name' => 'Martha Sharpe', 'credentials' => 'LPC Associate', 'role' => 'Licensed Professional Counselor Associate', 'homeRole' => 'LPC Associate', 'pronouns' => 'she/her', 'format' => 'Virtually Across Texas', 'image' => '/images/team/martha-sharpe.jpg', 'profileImage' => '/images/profile-martha.jpg', 'practice' => 'Sana Counseling & Wellness, PLLC', 'practiceLogo' => '/images/sana-logo.png', 'note' => 'Compassionate, collaborative counseling focused on understanding your experiences and navigating life’s challenges.', 'tags' => ['Grief', 'Personal Growth', 'End of Life Transitions', 'Adults and Teens'], 'supervised' => true],
    ['path' => '/emily-wright/', 'tier' => 'associate', 'home' => true, 'name' => 'Emily Wright', 'credentials' => 'MS, LPC Associate', 'role' => 'Licensed Professional Counselor Associate', 'homeRole' => 'LPC Associate', 'pronouns' => 'she/her', 'format' => 'Virtually Across Texas', 'image' => '/images/team/emily-wright.jpg', 'profileImage' => '/images/team/emily-wright-profile.jpg', 'note' => 'Helping individuals navigate life’s complexities, understand the connection between emotional and physical wellbeing, and find meaningful ways forward.', 'tags' => ['Reproductive Health', 'Trauma', 'Life Transitions', 'Adults and Couples'], 'supervised' => true],
    ['path' => '/caity-boyd/', 'tier' => 'intern', 'home' => true, 'name' => 'Caitlyn “Caity” Boyd', 'shortName' => 'Caitlyn Boyd', 'firstName' => 'Caitlyn', 'credentials' => 'BS · Graduate Counseling Intern', 'role' => 'Graduate Counseling Intern', 'homeRole' => 'Graduate Counseling Intern', 'pronouns' => 'she/her', 'format' => 'Virtually Across Texas', 'profileFormat' => 'Virtual Across Texas', 'image' => '/images/team/caity-boyd.jpg', 'note' => 'A collaborative approach to understanding life’s challenges, building resilience, and navigating personal and family dynamics.', 'tags' => ['ADHD', 'Trauma', 'Single Parenting', 'Adults and Teens'], 'supervised' => true],
    ['path' => '/patrick-butson/', 'tier' => 'intern', 'name' => 'Patrick Butson', 'credentials' => 'Graduate Counseling Intern', 'role' => 'Graduate Counseling Intern', 'homeRole' => 'Graduate Counseling Intern', 'pronouns' => 'he/him', 'format' => 'Virtually Across Texas', 'profileFormat' => 'Virtual Counseling Throughout Texas', 'image' => '/images/team/patrick-butson.jpg', 'note' => 'Helping adults navigate anxiety, identity, existential questions, and significant life transitions with curiosity, empathy, and a healthy sense of humor.', 'tags' => ['Anxiety & Depression', 'Identity', 'Midlife & Life Transitions', 'Adults'], 'supervised' => true],
    ['path' => null, 'tier' => 'intern', 'name' => 'Nicole Watkins', 'credentials' => 'Graduate Counseling Intern', 'role' => 'Graduate Counseling Intern', 'pronouns' => 'she/her', 'format' => 'Virtually Across Texas', 'image' => '/images/team/nicole-watkins.jpg', 'note' => '', 'tags' => [], 'supervised' => true],
    ['path' => null, 'link' => 'https://www.carlsonbrian.com/', 'tier' => 'other', 'name' => 'Brian Colson', 'credentials' => 'M.S. in Education', 'role' => 'Wellness Strategist', 'pronouns' => 'he/him', 'format' => 'Wellness Strategist · Student Advocate · Family & Education Mediator', 'image' => '/images/team/brian-colson.jpg', 'note' => '', 'tags' => ['Wellness Strategy', 'Student Advocacy', 'Family & Education Mediation'], 'nonclinical' => true],
    ['path' => '/hazel-dettmer/', 'tier' => 'facilitator', 'name' => 'Hazel Dettmer', 'credentials' => 'BSW', 'role' => 'Group Facilitator', 'pronouns' => 'she/her', 'format' => 'Support Group Facilitation', 'image' => '/images/team/hazel-dettmer.jpg', 'note' => 'Creating welcoming, affirming spaces where shared experiences foster connection, understanding, and a sense of belonging.', 'tags' => ['LGBTQIA+ Affirming Support', 'Group Facilitation', 'Peer Connection', 'Community and Belonging'], 'nonclinical' => true],
    ['path' => '/lynn/', 'tier' => 'leadership', 'name' => 'Lynn Hixon III', 'credentials' => 'MA', 'role' => 'Director of Operations', 'pronouns' => 'he/him', 'format' => 'Practice Operations · Nonclinical Role', 'image' => '/images/team/lynn-hixon.jpg', 'note' => 'Bringing people, processes, and resources together to support a seamless experience for our clients and Care Team.', 'tags' => ['Navy Veteran', 'LEO', 'Leadership', 'Practice Support'], 'nonclinical' => true],
];

$service = fn (string $path, string $title, string $key, string $label, string $desc, array $extra = []) => [
    'path' => $path, 'title' => $title,
    'image' => $media["card-$key"]['src'], 'imageAlt' => $media["card-$key"]['alt'],
    'hero' => $media["hero-$key"], 'label' => $label, 'desc' => $desc,
] + $extra;

$services = [
    $service('/anxiety-and-depression/', 'Anxiety & Depression', 'anxiety', 'A little room to breathe', 'Understand what feels overwhelming, reconnect with yourself, and find a way forward.'),
    $service('/neurodivergence/', 'Neurodivergent Care', 'neurodivergence', 'Care that works with your brain', 'Explore ADHD, masking, sensory needs, executive functioning, and your own ways of being.'),
    $service('/trauma/', 'Trauma & Recovery', 'trauma', 'Safety at your own pace', 'Make sense of survival patterns and build more room for trust, connection, and choice.'),
    $service('/relationships/', 'Relationships & Connection', 'relationships', 'Find your way back to each other', 'Support for individuals, couples, and families navigating communication, conflict, and trust.'),
    $service('/stress/', 'Stress & Burnout', 'stress', 'Make room for recovery', 'Explore ongoing pressure, protect your energy, and develop more sustainable boundaries.'),
    $service('/life-challenges/', 'Life Changes & Loss', 'life-challenges', 'A place for the next chapter', 'Space to process grief, transitions, uncertainty, identity shifts, and difficult decisions.', ['detailImage' => $media['home-intro']]),
    $service('/lgbtq-affirmative-support/', 'LGBTQIA+ Affirming Support', 'lgbtq', 'Show up as yourself', 'Welcoming care that sees the whole person and follows what matters to you.'),
];
unset($service);

$serviceHeadlines = [
    '/anxiety-and-depression/' => ['A little room', 'to breathe.'],
    '/neurodivergence/' => ['Care that works', 'with your brain.'],
    '/trauma/' => ['Your story. Your pace.', 'A way forward.'],
    '/relationships/' => ['Make room for', 'connection.'],
    '/stress/' => ['You can pause.', 'You can exhale.'],
    '/life-challenges/' => ['When life changes,', 'find your footing.'],
    '/lgbtq-affirmative-support/' => ['All of you', 'is welcome here.'],
];

$legalPaths = ['/client-rights/', '/good-faith-estimate/', '/website-privacy-policy/', '/terms-of-use/', '/client-information-and-website-disclosures/'];
$resourceLinks = [
    ['/pricing/', 'Insurance & Pricing'], ['/frequently-asked-questions/', 'FAQ'],
    ['/client-rights/', 'Client Rights'], ['/good-faith-estimate/', 'Good Faith Estimate'],
    ['/client-information-and-website-disclosures/', 'Credentials and Disclosures'],
    ['/website-privacy-policy/', 'Website Privacy'], ['/terms-of-use/', 'Terms of Use'],
];

$rates = [
    ['title' => 'Licensed Professional Counselor', 'subtitle' => 'Fully licensed counselor with advanced clinical training and experience.', 'individual' => 165, 'couples' => 185, 'path' => '/careteam/#lpc', 'label' => 'LPC'],
    ['title' => 'LPC Associate', 'subtitle' => 'Provisionally licensed counselor practicing under the supervision of a board approved LPC Supervisor.', 'individual' => 135, 'couples' => 155, 'path' => '/careteam/#associate', 'label' => 'LPC ASSOCIATE'],
    ['title' => 'Graduate Counseling Intern', 'subtitle' => 'Graduate student completing supervised clinical training as part of a counseling degree program.', 'individual' => 70, 'couples' => 85, 'path' => '/careteam/#intern', 'label' => 'COUNSELING INTERN', 'note' => 'Graduate counseling intern sessions are private pay only and cannot be billed to insurance through LifeWise.'],
];

$insurers = ['Aetna', 'Aetna Medicare Advantage', 'Anthem EAP (Standard & Expanded)', 'Ascension Smart Health', 'Blue Cross / Blue Shield (MA & TX)', 'Carelon', 'Cigna', 'Curative', 'Devoted Health Medicare Advantage', 'Horizon Blue Cross / Blue Shield (NJ)', 'Humana Medicare Advantage', 'Optum (Oscar, Oxford & United Health Care)', 'Providence Health Plan (Medicare Advantage)', 'TRICARE', 'TriWest'];

$articles = [];
foreach ($content as $articlePath => $articlePage) {
    if (!empty($articlePage['article'])) $articles[] = $articlePage + ['path' => $articlePath];
}
unset($articlePath, $articlePage);

/** Lookup helper: first item in $list whose $key equals $value. */
function find_by(array $list, string $key, string $value): ?array
{
    foreach ($list as $item) if (($item[$key] ?? null) === $value) return $item;
    return null;
}

/** Service page FAQs: three service-specific questions, then the shared practical ones. */
$serviceFaqShared = [
    ['Do you offer virtual and in person counseling?', 'Yes. LifeWise offers virtual counseling throughout Texas, with in person appointments available in select locations depending on your counselor.'],
    ['How do I get started?', 'Schedule a complimentary 15-minute consultation. We’ll talk briefly about what you’re looking for and help you find the counselor who may be the best fit.'],
];
$serviceFaqs = [
    '/anxiety-and-depression/' => [
        ['What if I’m not sure whether it’s anxiety or depression?', 'You don’t need a label to begin. You may simply know that you don’t feel like yourself anymore, and that is enough. Counseling can help you understand what’s happening beneath the symptoms.'],
        ['What does counseling for anxiety and depression look like?', 'Together we look at the triggers and patterns behind how you feel, build practical ways to manage stress and overwhelm, and explore the thoughts and habits that may no longer be helping.'],
        ['Anxiety doesn’t always look like panic for me. Can you still help?', 'Yes. Anxiety can look like functioning well on the outside while your mind and body stay on alert, and depression can look like exhaustion or numbness rather than sadness. All of that is welcome here.'],
    ],
    '/neurodivergence/' => [
        ['Do I need a formal diagnosis to get support?', 'No. Whether you have a diagnosis, are exploring one, or are simply curious about how your brain works, you are welcome to begin.'],
        ['Will counseling try to change how my brain works?', 'No. Our approach is affirming. Rather than asking you to fit a mold, we work with your brain to find strategies and ways of living that suit you.'],
        ['What kinds of things can we work on?', 'Common topics include ADHD, masking and unmasking, sensory needs, executive functioning, burnout, and understanding your own ways of being.'],
    ],
    '/trauma/' => [
        ['Do I have to talk about my trauma in detail?', 'No. Counseling does not require you to relive or describe traumatic experiences before you are ready. We can focus on stabilization, regulation, coping skills, patterns, and current concerns.'],
        ['What if I’m not sure what I went through “counts” as trauma?', 'You don’t need to prove anything to begin. If something still affects how you feel, react, or connect with others, it deserves care and attention.'],
        ['Do you work with first responders and veterans?', 'Yes. We provide trauma-informed counseling for first responders, veterans, military members, dispatchers, and their families.'],
    ],
    '/relationships/' => [
        ['Can I come to counseling on my own?', 'Yes. Many people work on relationship patterns individually. We also offer couples and family counseling when everyone would like to take part.'],
        ['What if my partner isn’t sure about counseling?', 'That’s common. You can start on your own, and a complimentary consultation can help you both understand what sessions might look like before deciding.'],
        ['Is this only for romantic relationships?', 'No. We support individuals, couples, and families with communication, conflict, trust, and connection in all kinds of relationships.'],
    ],
    '/stress/' => [
        ['How do I know if it’s stress or burnout?', 'Stress often feels like too much at once. Burnout can feel like running on empty: exhaustion, detachment, and feeling less effective. You don’t need to know which it is to reach out.'],
        ['Can counseling help if I can’t change my job or responsibilities?', 'Yes. Counseling can help you protect your energy, set more sustainable boundaries, and find small changes that make a real difference, even when the bigger picture stays the same.'],
        ['I don’t have much time. Is counseling realistic for me?', 'Virtual sessions across Texas can make care easier to fit into a full schedule. Most sessions are about 50 to 60 minutes.'],
    ],
    '/life-challenges/' => [
        ['Does it have to be a big life change to seek support?', 'No. Any change that leaves you feeling uncertain, unsettled, or unlike yourself is worth talking about, big or small.'],
        ['Is there a right time to start counseling after a loss?', 'There is no right or wrong time. Some people reach out right away, others months or years later. Grief moves at its own pace, and so can counseling.'],
        ['What if I don’t know what I want next?', 'That’s okay. Counseling can be a place to sit with uncertainty, explore your options, and make difficult decisions with more clarity.'],
    ],
    '/lgbtq-affirmative-support/' => [
        ['Do I need to be out to get support?', 'No. Wherever you are in your journey, you are welcome here, and you decide what you share and when.'],
        ['Will counseling focus only on my identity?', 'Only if you want it to. Affirming care sees the whole person and follows what matters to you, whether that’s identity, relationships, anxiety, or anything else.'],
        ['Do you offer group support?', 'Yes. LifeWise offers an LGBTQIA+ support group, an affirming space for connection, shared experience, and belonging.'],
    ],
];

/*
 * Per-service overrides from client feedback. `heroImage` swaps the hero photo
 * (media key), and the remaining keys replace the copy parsed from the imported page.
 */
$serviceCopy = [
    '/anxiety-and-depression/' => [
        'heroImage' => 'home-card-individual',
        'headline' => ['There’s More to Life', 'Than Just Getting Through It.'],
        'desc' => 'When anxiety or depression begins affecting your daily life, relationships, or emotional wellbeing, counseling can help you understand what you’re experiencing and develop practical ways to manage it.',
        'note' => 'Virtual Counseling Throughout Texas | In Person in Select Locations',
        'introEyebrow' => 'DOES ANY OF THIS SOUND FAMILIAR?',
        'introTitle' => 'Anxiety and Depression Don’t Always Look the Way You Expect.',
        'intro' => [
            'Anxiety doesn’t always look like panic. Sometimes it’s appearing calm and capable on the outside while your mind races and your body remains on high alert.',
            'Depression doesn’t always look like sadness. Sometimes it’s exhaustion, withdrawal, emotional numbness, or simply going through the motions without feeling connected to your life.',
        ],
        'symptomGroups' => [
            'Anxiety Symptoms' => ['Persistent worry or overthinking', 'Racing thoughts or difficulty concentrating', 'Restlessness or irritability', 'Physical tension or feeling on edge', 'Difficulty sleeping', 'Feeling overwhelmed', 'Avoiding situations that cause distress'],
            'Depression Symptoms' => ['Persistent sadness or emotional numbness', 'Loss of interest or enjoyment', 'Fatigue or lack of motivation', 'Withdrawal from others', 'Changes in sleep or appetite', 'Difficulty concentrating', 'Feelings of hopelessness or worthlessness'],
        ],
        'understanding' => [[
            'title' => 'Sometimes the Symptom Is Only Part of the Story.',
            'paras' => [
                'Anxiety and depression don’t always have a single cause. Chronic stress, trauma, burnout, grief, relationship difficulties, neurodivergence, and major life changes can all influence emotional wellbeing.',
                'Understanding how these experiences affect your thoughts, emotions, and behaviors can be an important part of making meaningful changes.',
            ],
        ]],
        'counselingTitle' => ['Understanding Patterns.', 'Making Meaningful Changes.'],
        'counselingText' => 'Counseling isn’t about following a one size fits all formula. It’s about understanding your experiences, recognizing patterns that may be contributing to your symptoms, and developing strategies that work for you.',
        'cards' => [
            ['Understand Your Patterns', 'Explore the thoughts, behaviors, experiences, and triggers that may contribute to anxiety or depression.'],
            ['Develop Practical Strategies', 'Learn ways to manage overwhelming emotions, reduce stress, and respond more effectively to everyday challenges.'],
            ['Make Meaningful Changes', 'Work toward healthier patterns, stronger relationships, and greater confidence in managing life’s challenges.'],
        ],
        'faqEyebrow' => 'QUESTIONS ABOUT ANXIETY AND DEPRESSION',
        'faqs' => [
            ['What if I’m not sure whether it’s anxiety or depression?', 'You don’t need a diagnosis to begin counseling. We can explore what you’re experiencing, better understand your symptoms, and determine what approaches may be helpful.'],
            ['What does counseling for anxiety and depression look like?', 'Counseling is individualized. Depending on your needs, sessions may involve understanding emotional patterns, developing coping strategies, addressing underlying concerns, and making changes in how you approach everyday life.'],
            ['Do you offer virtual and in person counseling?', 'Yes. LifeWise offers virtual counseling throughout Texas, with in person appointments available in select locations depending on your counselor.'],
        ],
        'endingTitle' => 'Ready to Start a Conversation?',
        'endingText' => 'Finding the right counselor matters. Our complimentary 15 minute video consultation gives you an opportunity to ask questions, discuss your preferences, and explore which LifeWise counselor may be the right fit.',
        'related' => [
            ['/neurodivergence/', 'Neurodivergent and LGBTQIA+ Affirming Care'],
            ['/trauma/', 'Trauma and PTSD'],
            ['/relationships/', 'Couples and Relationships'],
        ],
    ],
    '/neurodivergence/' => [
        'heroImage' => 'home-card-affirming',
        'headline' => ['Care That Respects', 'Who You Are.'],
        'desc' => 'Your brain, identity, and experiences are part of what makes you who you are. Counseling should help you better understand yourself, navigate challenges, and develop strategies that support your individual needs without asking you to change who you are.',
        'note' => 'Virtual Counseling Throughout Texas | In Person in Select Locations',
        'introEyebrow' => 'DOES ANY OF THIS SOUND FAMILIAR?',
        'introTitle' => 'When Being Yourself Feels Like Hard Work.',
        'intro' => [
            'You may have spent years masking, adapting, or trying to meet expectations that don’t reflect how you think, feel, or experience the world. Sometimes the effort to fit in becomes so familiar that you don’t recognize how exhausting it has become.',
        ],
        'symptomGroups' => [
            'Experiences You May Recognize' => ['Difficulty with attention or executive functioning', 'Sensory sensitivities or overwhelm', 'Emotional intensity or difficulty regulating emotions', 'Masking or hiding parts of yourself', 'Feeling misunderstood or disconnected', 'Rejection sensitivity or fear of judgment', 'Challenges with organization, routines, or transitions', 'Stress related to identity, relationships, or belonging'],
        ],
        'understanding' => [[
            'title' => 'Understanding Yourself Beyond Expectations.',
            'paras' => [
                'Neurodivergence and identity can influence how you experience relationships, work, communication, and everyday life. Challenges may arise not because something is wrong with you, but because your environment, expectations, or available support don’t align with your needs.',
                'Counseling offers an opportunity to explore these experiences, recognize your strengths, and develop practical ways to navigate challenges while remaining authentic to yourself.',
            ],
        ]],
        'counselingTitle' => ['Understanding Yourself.', 'Finding What Works.'],
        'counselingText' => 'Counseling is an opportunity to better understand your experiences, address challenges, and develop practical strategies that respect your identity, strengths, and individual needs.',
        'cards' => [
            ['Understand Your Patterns', 'Explore how attention, sensory experiences, emotions, relationships, and expectations influence your daily life.'],
            ['Explore Identity and Authenticity', 'Examine the pressures to mask, conform, or meet others’ expectations while developing greater confidence in expressing who you are.'],
            ['Develop Practical Strategies', 'Build personalized approaches to managing stress, executive functioning challenges, emotional overwhelm, and everyday responsibilities.'],
        ],
        'faqEyebrow' => 'QUESTIONS ABOUT NEURODIVERGENT AND LGBTQIA+ AFFIRMING CARE',
        'faqs' => [
            ['Do I need a formal diagnosis to begin counseling?', 'No. You can explore your experiences and concerns without having a formal diagnosis. Counseling can help you better understand your needs and determine appropriate next steps.'],
            ['Will counseling try to change who I am?', 'No. Affirming counseling respects neurodivergence, gender identity, and sexual orientation. The focus is on addressing concerns, developing useful strategies, and supporting your individual goals rather than changing your identity.'],
            ['What can we work on in counseling?', 'Depending on your needs, counseling may address ADHD, executive functioning, anxiety, relationships, identity exploration, burnout, self acceptance, and emotional wellbeing.'],
            ['Do you offer virtual and in person counseling?', 'Yes. LifeWise offers virtual counseling throughout Texas and in person appointments in select locations, depending on provider availability.'],
        ],
        'endingTitle' => 'Ready to Start a Conversation?',
        'endingText' => 'Finding the right counselor matters. Our complimentary 15 minute video consultation is an opportunity to discuss your needs, ask questions, and explore which LifeWise counselor may be the right fit.',
        'related' => [
            ['/anxiety-and-depression/', 'Anxiety and Depression'],
            ['/trauma/', 'Trauma and PTSD'],
            ['/relationships/', 'Couples and Relationships'],
        ],
    ],
    '/trauma/' => [
        'heroImage' => 'home-card-trauma',
        'headline' => ['Your Past Doesn’t Have to', 'Define Your Future.'],
        'desc' => 'Trauma can influence how you think, feel, respond to stress, and connect with others, sometimes long after the experience has ended. Counseling can help you understand these responses, develop practical strategies, and regain a greater sense of control over your life.',
        'note' => 'Virtual Counseling Throughout Texas | In Person in Select Locations',
        'introEyebrow' => 'DOES ANY OF THIS SOUND FAMILIAR?',
        'introTitle' => 'When Survival Mode Becomes Everyday Life.',
        'intro' => [
            'Trauma doesn’t always look like flashbacks or visible distress. Sometimes it’s constantly anticipating problems, struggling to relax, feeling emotionally disconnected, or reacting strongly to situations you can’t quite explain.',
        ],
        'symptomGroups' => [
            'Trauma and PTSD Symptoms' => ['Hypervigilance or constantly feeling on guard', 'Intrusive memories or nightmares', 'Emotional numbness or detachment', 'Irritability or strong emotional reactions', 'Avoidance of certain situations or reminders', 'Difficulty trusting others', 'Shame, guilt, or self blame', 'Relationship difficulties', 'Sleep disturbances', 'Feeling unsafe even when no immediate danger exists'],
        ],
        'symptomNote' => 'Not everyone experiences trauma in the same way, and having some of these symptoms does not necessarily mean you have PTSD.',
        'understanding' => [
            [
                'title' => 'Trauma Is Not Always a Single Event.',
                'paras' => [
                    'Trauma can develop following an overwhelming event, repeated exposure to stressful experiences, abuse, neglect, betrayal, violence, or difficult relationships.',
                    'Sometimes the effects are immediately recognizable. Other times, patterns develop gradually and become so familiar that you may not connect them to earlier experiences.',
                    'Trauma can influence how your nervous system responds to stress, how you interpret situations, and how you experience safety and connection. Understanding these responses is an important part of developing healthier ways to navigate everyday life.',
                ],
            ],
            [
                'id' => 'first-responders-and-veterans',
                'eyebrow' => 'TRAUMA IN FIRST RESPONDERS AND VETERANS',
                'title' => 'The Impact of Repeated Exposure.',
                'paras' => [
                    'First responders, veterans, military personnel, and dispatchers may experience unique challenges related to repeated exposure to traumatic events, occupational stress, and the expectation to remain composed under pressure.',
                    'These experiences can contribute to hypervigilance, emotional detachment, irritability, disrupted sleep, and difficulty transitioning between professional responsibilities and personal relationships.',
                    'LifeWise provides specialized counseling informed by the experiences and demands of these professions.',
                ],
                'link' => ['/stacy/', 'Explore First Responder and Veteran Counseling'],
            ],
        ],
        'counselingTitle' => ['Understanding Your Responses.', 'Reclaiming Your Choices.'],
        'counselingText' => 'Trauma informed counseling recognizes that many reactions developed as ways to cope with difficult experiences. The goal is not to erase your past but to understand how it affects you today and develop healthier ways to respond.',
        'cards' => [
            ['Understand Your Responses', 'Explore how past experiences influence your thoughts, emotions, behaviors, and relationships.'],
            ['Develop Emotional Regulation Skills', 'Learn practical strategies to manage overwhelm, recognize triggers, and respond to stress more effectively.'],
            ['Recognize and Change Patterns', 'Identify coping behaviors that may no longer be helpful while developing greater confidence, healthier boundaries, and stronger connections.'],
        ],
        'faqEyebrow' => 'QUESTIONS ABOUT TRAUMA AND PTSD',
        'faqs' => [
            ['Do I have to talk about my trauma in detail?', 'No. Trauma counseling does not require you to immediately describe painful experiences. Sessions can begin by addressing current concerns, developing coping strategies, and establishing a comfortable therapeutic relationship.'],
            ['What if I’m not sure whether my experiences qualify as trauma?', 'You don’t need a PTSD diagnosis or a particular type of experience to seek counseling. We can explore how your experiences may be affecting your emotional wellbeing, relationships, and daily life.'],
            ['Do you work with first responders and veterans?', 'Yes. LifeWise provides specialized counseling for first responders, veterans, and others navigating occupational stress, trauma exposure, and the challenges that can accompany these roles.'],
            ['Do you offer virtual and in person counseling?', 'Yes. LifeWise offers virtual counseling throughout Texas and in person appointments in select locations, depending on provider availability.'],
        ],
        'endingTitle' => 'Ready to Start a Conversation?',
        'endingText' => 'Finding the right counselor matters. Our complimentary 15 minute video consultation gives you an opportunity to discuss your needs, ask questions, and explore which LifeWise counselor may be the right fit.',
        'related' => [
            ['/anxiety-and-depression/', 'Anxiety and Depression'],
            ['/neurodivergence/', 'Neurodivergent and LGBTQIA+ Affirming Care'],
            ['/relationships/', 'Couples and Relationships'],
        ],
    ],
    '/relationships/' => [
        'heroImage' => 'home-card-relationships',
        'headline' => ['Better Relationships', 'Begin with Understanding.'],
        'desc' => 'Relationships can be complicated. Whether you’re navigating recurring conflict, rebuilding trust, adjusting to life changes, or feeling disconnected from someone important, counseling can help you recognize patterns and develop healthier ways of relating.',
        'note' => 'Virtual Counseling Throughout Texas | In Person in Select Locations',
        'introEyebrow' => 'DOES ANY OF THIS SOUND FAMILIAR?',
        'introTitle' => 'When the Same Problems Keep Coming Back.',
        'intro' => [
            'Sometimes it’s not one big issue but the same conversations, misunderstandings, or unresolved frustrations that continue to create distance. You may care deeply about someone while struggling to communicate, feel understood, or find common ground.',
        ],
        'symptomGroups' => [
            'Common Relationship Challenges' => ['Recurring arguments or unresolved conflict', 'Difficulty communicating needs or emotions', 'Feeling unheard, dismissed, or misunderstood', 'Emotional distance or lack of intimacy', 'Trust concerns or betrayal', 'Resentment or unresolved hurt', 'Difficulty establishing healthy boundaries', 'Differences in expectations or priorities', 'Parenting or family disagreements', 'Difficulty reconnecting after conflict'],
        ],
        'understanding' => [[
            'title' => 'Sometimes the Argument Isn’t Really the Argument.',
            'paras' => [
                'Relationship difficulties often involve more than the disagreement itself. Unspoken expectations, past experiences, attachment patterns, communication styles, and emotional responses can influence how people interpret and react to one another.',
                'Stress, trauma, parenting responsibilities, neurodivergence, and major life transitions can also affect relationships. Understanding these influences can help identify patterns that contribute to conflict and disconnection.',
            ],
        ]],
        'counselingTitle' => ['Understanding Each Other.', 'Changing the Pattern.'],
        'counselingText' => 'Relationship counseling provides an opportunity to examine recurring difficulties, improve communication, and develop healthier ways of navigating challenges. Counseling may involve individuals, couples, or families, depending on the circumstances and goals.',
        'cards' => [
            ['Recognize Relationship Patterns', 'Identify how communication, emotional responses, and past experiences contribute to recurring conflict or disconnection.'],
            ['Improve Communication and Boundaries', 'Develop more effective ways to express needs, navigate disagreements, establish boundaries, and understand different perspectives.'],
            ['Rebuild Connection and Trust', 'Address unresolved hurt, strengthen emotional understanding, and explore ways to develop healthier relationships.'],
        ],
        'faqEyebrow' => 'QUESTIONS ABOUT COUPLES AND RELATIONSHIPS',
        'faqs' => [
            ['Can I attend relationship counseling without my partner?', 'Yes. Individual counseling can help you explore relationship patterns, understand your needs, strengthen boundaries, and consider changes you may want to make, even when your partner isn’t participating.'],
            ['What if my partner is hesitant about counseling?', 'It’s common for partners to have different levels of comfort with counseling. You can begin individually to explore your concerns, communication patterns, and available options without pressuring your partner to participate.'],
            ['Is relationship counseling only for romantic couples?', 'No. Counseling may address concerns involving romantic partners, family members, parenting relationships, and other important interpersonal connections. The appropriate format depends on your needs and provider availability.'],
            ['Do you offer virtual and in person counseling?', 'Yes. LifeWise offers virtual counseling throughout Texas and in person appointments in select locations, depending on provider availability.'],
        ],
        'endingTitle' => 'Ready to Start a Conversation?',
        'endingText' => 'You don’t have to wait until a relationship reaches a breaking point. Our complimentary 15 minute video consultation offers an opportunity to discuss your concerns, ask questions, and explore which LifeWise counselor may be the right fit.',
        'related' => [
            ['/anxiety-and-depression/', 'Anxiety and Depression'],
            ['/neurodivergence/', 'Neurodivergent and LGBTQIA+ Affirming Care'],
            ['/trauma/', 'Trauma and PTSD'],
        ],
    ],
];
