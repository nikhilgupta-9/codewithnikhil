<?php
// Batch 6 of 31: extra content for pages not yet indexed by Google
// (Search Console URL Inspection, 19 Dec 2026). See includes/seo-unindexed-layer.php.
return [
  'crm-development-abu-dhabi' => [
    'title' => 'CRM Developer Abu Dhabi | ICV, ADGM & WhatsApp - NikhilWorks',
    'description' => 'CRM work for Abu Dhabi suppliers and firms: ICV certificate tracking, tender stages, ADGM or PDPL data rules, VAT-ready records and WhatsApp logging.',
    'heading' => 'What Abu Dhabi suppliers ask a CRM to track',
    'paragraphs' => [
      'Abu Dhabi\'s economy runs through a few large buyers. Oil and gas suppliers sell into the ADNOC group, contractors bid on government and semi-government projects, and manufacturers in KEZAD and Musaffah supply both. For many of these firms the In-Country Value (ICV) certificate affects whether they can win a tender, so we often add ICV score and certificate expiry to the company record, with a reminder before renewal. A CRM developer in Abu Dhabi should treat that as a core field, not an extra.',
      'Companies licensed in Abu Dhabi Global Market (ADGM) have their own data protection regulations, separate from the federal law that covers mainland companies. If you are in ADGM, we keep consent records, retention rules and access logs in line with that framework, and we check where your CRM vendor stores data before you sign up.',
      'Sales and accounts need to talk to each other here because VAT applies to most invoices. We connect Zoho CRM or HubSpot to Zoho Books, QuickBooks or your ERP so the TRN and billing address on the customer record match the tax invoice. The UAE has also announced a national e-invoicing system, and a CRM that already holds clean customer data makes that switch easier.',
      'Most client conversations happen on WhatsApp. Linking WhatsApp Business to the CRM lets the team log chats against the right account, so a manager can see the full history even when a salesperson is on leave.',
    ],
    'points_heading' => 'Common requests from Abu Dhabi clients',
    'points' => [
      'ICV certificate and score fields with expiry reminders',
      'Tender and pre-qualification stages for government and semi-government buyers',
      'Data handling set up for ADGM rules or the federal PDPL, depending on your licence',
      'TRN fields and accounting sync for VAT invoices',
      'WhatsApp Business chats logged against each account',
    ],
    'faqs' => [
      [
        'q' => 'Does it matter if our company is in ADGM or on the mainland?',
        'a' => 'Yes, for data protection. ADGM has its own regulations while mainland firms follow the federal PDPL, so consent and retention settings are chosen to match your licence.',
      ],
      [
        'q' => 'Can the CRM remind us when our ICV certificate is due?',
        'a' => 'Yes. We add the certificate date as a field and set an automatic reminder for whoever handles renewal, usually a few weeks before it expires.',
      ],
    ],
  ],
  'crm-development-bristol' => [
    'title' => 'CRM Development Bristol | Xero & Companies House - NikhilWorks',
    'description' => 'Bristol CRM integrations: Companies House lookups, Xero or FreeAgent sync, aerospace certification tracking and pitch-to-project flow for creative studios.',
    'heading' => 'Connecting a Bristol CRM to the tools you already use',
    'paragraphs' => [
      'Engineering suppliers around Filton and Patchway sell into a supply chain where approvals matter. A buyer may need to see that you hold AS9100 certification or that a part is approved for a specific programme. Instead of keeping that in someone\'s inbox, we add certification records and expiry dates to the CRM, linked to each customer that requires them. When an audit date comes up, the account owner gets a reminder.',
      'For B2B records, Companies House has a free public API. We use it so that adding a new UK customer pulls in the registered name, company number and registered office. That cuts down on duplicate accounts and on invoices sent to a trading name instead of the legal entity.',
      'Studios around Stokes Croft, Temple Quarter and the Harbourside tend to run on Xero or FreeAgent. For a creative studio, the useful link is between a won pitch, the project budget and the invoices raised against it. Our CRM development in Bristol sets things up so a deal moves into a project with its fee, then shows what has been billed so far and what is left.',
      'Under UK GDPR, a person can ask what data you hold on them, and you generally have one month to respond. A custom CRM with a single export action for one contact, plus a clear record of where each lead came from, makes those requests routine.',
    ],
    'points_heading' => 'Integrations Bristol clients usually ask for',
    'points' => [
      'Companies House lookups when new UK companies are added',
      'Xero or FreeAgent sync for invoices and payment status',
      'Certification and audit-date tracking for aerospace and engineering buyers',
      'Pitch-to-project flow for studios billing by phase or retainer',
      'Lead source and consent records ready for UK GDPR requests',
    ],
    'faqs' => [
      [
        'q' => 'Can you connect the CRM to Xero?',
        'a' => 'Yes. HubSpot and Salesforce have Xero connectors, and on Zoho or a custom build we use Xero\'s API directly, so contacts, invoices and payment status can move both ways.',
      ],
      [
        'q' => 'Will the CRM help us answer subject access requests?',
        'a' => 'It helps. We add a way to export one person\'s full record and log where their data came from, though your own data protection process still decides how you respond.',
      ],
    ],
  ],
  'crm-development-canada' => [
    'title' => 'CRM Development Canada | CASL Consent & Sales Tax - NikhilWorks',
    'description' => 'Canadian CRM builds with CASL consent tracking, implied consent expiry, province-based GST, HST and PST on quotes, and privacy request handling built in.',
    'heading' => 'Canadian rules your CRM should know about',
    'paragraphs' => [
      'Canada\'s Anti-Spam Legislation (CASL) is one of the stricter email laws anywhere. Before you send a commercial email you need consent, and implied consent from a purchase or an inquiry expires after a set period. A CRM that does not record when and how consent was given leaves your marketing team guessing. So our CRM development in Canada starts with consent fields: type of consent, date, source, and an expiry date the system works out for implied consent.',
      'Privacy rules depend on where you operate. PIPEDA covers most private businesses federally, Alberta and British Columbia have their own private-sector laws, and Quebec\'s Law 25 adds stricter consent and breach duties. We do not give legal advice, but we can build retention rules, access logs and a clean export of a single person\'s data, which each of these laws expects you to manage.',
      'Sales tax is the other thing a Canadian CRM often gets wrong. Ontario and the Atlantic provinces use HST, while others charge GST alone or GST plus a provincial tax. Quotes created in Zoho, HubSpot or Salesforce need to pick the right rate based on where the customer is. We set that rule once and pass quotes to QuickBooks Online, Xero or Sage so invoices match.',
      'Many Canadian companies also sell into the United States. Splitting pipelines and reports by country and province shows where revenue really comes from, and keeps US prospects out of Canadian consent rules that do not fit them.',
    ],
    'points_heading' => 'What we set up for Canadian CRM clients',
    'points' => [
      'CASL consent tracking, with automatic expiry dates for implied consent',
      'Unsubscribe handling that updates every list and sequence at once',
      'Province-based tax rules on quotes for GST, HST and PST',
      'Access logs and single-contact export for privacy requests',
      'Separate pipelines or reports for Canadian and US sales',
    ],
    'faqs' => [
      [
        'q' => 'Does the CRM handle CASL implied consent expiry?',
        'a' => 'Yes. We store the date of the purchase or inquiry and calculate when implied consent runs out, so the contact drops out of marketing sends unless they give express consent.',
      ],
      [
        'q' => 'Can quotes show the right tax for each province?',
        'a' => 'Yes. Tax rules are set by the customer\'s province so each quote shows GST, HST or PST as needed, and the same figures pass through to your accounting software.',
      ],
    ],
  ],
  'ads-management-sharjah' => [
    'title' => 'Google Ads Management Sharjah | Schools & Local Ads - NikhilWorks',
    'description' => 'Sharjah Google and Meta ads for schools, retailers and clinics: admission-season budgets, evening schedules for Dubai commuters and Ramadan timing.',
    'heading' => 'Ads for Sharjah families, students and commuters',
    'paragraphs' => [
      'Education is one of Sharjah\'s biggest advertising categories. Private schools compete for families each admission season, and universities around University City recruit students from across the UAE and abroad. Demand peaks in the months before the academic year starts, so we plan Google Search and Meta budgets around enrolment deadlines and stop spending once seats are full. Open day campaigns can run on Meta with a booking form, while Search captures parents comparing curricula such as British, American, IB or Indian.',
      'Many Sharjah residents work in Dubai and search for services near home in the evening and on weekends. For PPC management in Sharjah, we schedule ads for those hours and target residential areas like Al Nahda, Al Taawun, Al Majaz and Muwaileh. Some businesses also gain from targeting Dubai residents looking for lower prices across the border.',
      'Sharjah has stricter public decency rules than some other emirates, and ad creative should respect them. We review images and copy for local norms before launch, especially for fashion, fitness and beauty brands running Meta ads. Arabic copy gets the same review, and imagery stays modest for family audiences.',
      'Ramadan changes when people browse and buy, with activity often moving later into the evening, so we adjust ad schedules and offers for the month. For retailers and clinics, Meta ads that open a WhatsApp chat tend to fit well, because many customers like to ask a quick question before visiting.',
    ],
    'points_heading' => 'How we plan Sharjah campaigns',
    'points' => [
      'Admission-season budgets for schools and universities',
      'Evening and weekend schedules for residents who work in Dubai',
      'Area targeting for Al Nahda, Al Taawun, Al Majaz and Muwaileh',
      'Creative reviewed for Sharjah\'s local norms',
      'Ramadan schedules and WhatsApp chat ads for retailers and clinics',
    ],
    'faqs' => [
      [
        'q' => 'When should a Sharjah school start admission ads?',
        'a' => 'Usually several months before the academic year, when families start comparing schools. We review your past enquiry dates to set the exact timing.',
      ],
      [
        'q' => 'Can we target Dubai residents from Sharjah?',
        'a' => 'Yes. We can run a separate campaign for Dubai areas with its own budget and message, often focused on price or convenience.',
      ],
    ],
  ],
  'ads-management-uae' => [
    'title' => 'Google Ads Management UAE | Permits & Verification - NikhilWorks',
    'description' => 'UAE Google and Meta ads with Trakheesi permits on Dubai property ads, advertiser and business verification, emirate-level campaigns and a seasonal calendar.',
    'heading' => 'Permits, verification and timing for UAE ad campaigns',
    'paragraphs' => [
      'Property ads in Dubai need a valid permit from the Dubai Land Department\'s Trakheesi system, and the permit details are expected to appear on listing ads. Running Google or Meta ads without one can get a brokerage into trouble with the regulator. For Google Ads management in the UAE, we keep each listing\'s permit number on the ad or landing page and pause ads when a permit expires.',
      'Google requires most advertisers to complete advertiser verification, confirming the legal business name and location. We help UAE clients prepare their trade licence details so the name in Google matches the licence, which avoids delays. On Meta, a verified business account and a properly set up page help prevent ad account restrictions.',
      'The UAE is seven emirates with different customers and costs. A Dubai Marina restaurant, a Ras Al Khaimah resort and an Ajman furniture store each need their own location targeting. We split campaigns by emirate, and within Dubai by area when the business is truly local. Smaller emirates such as Umm Al Quwain and Fujairah have limited audiences, so we often group them, while Dubai and Abu Dhabi get their own budgets.',
      'Seasonal events shape demand: Ramadan and Eid, the Dubai Shopping Festival, back-to-school in late summer and the cooler months when tourism peaks. We plan budgets and offers a few weeks ahead of each, and use click-to-WhatsApp and lead ads where customers prefer chat over forms.',
    ],
    'points_heading' => 'UAE account setup we handle',
    'points' => [
      'Trakheesi permit numbers on Dubai property ads, with expiry checks',
      'Google advertiser verification matched to your trade licence',
      'Meta business verification to reduce account restrictions',
      'Campaigns split by emirate and by Dubai area where it matters',
      'A seasonal calendar covering Ramadan, Eid, DSF and back-to-school',
    ],
    'faqs' => [
      [
        'q' => 'Do our Dubai property ads need a Trakheesi permit?',
        'a' => 'Yes, property ads in Dubai need a permit from the Dubai Land Department. We include the permit details and stop ads when a permit lapses.',
      ],
      [
        'q' => 'Why did Google ask us to verify our business?',
        'a' => 'Google\'s advertiser verification confirms who is behind the ads. We help you submit details that match your trade licence so the process goes smoothly.',
      ],
    ],
  ],
  'ads-management-virginia' => [
    'title' => 'PPC Management Virginia | Recruiting & Regional Ads - NikhilWorks',
    'description' => 'Virginia Google and Meta ads: cleared-talent recruiting under Meta\'s job ad rules, regional campaigns from NoVA to Hampton Roads, and opt-out aware tracking.',
    'heading' => 'Recruiting, military communities and statewide reach in Virginia',
    'paragraphs' => [
      'Many Northern Virginia contractors spend as much on recruiting as on sales, especially for cleared engineers and IT staff. Meta treats job ads as an employment Special Ad Category, which removes age and gender targeting and restricts other options. We build recruiting campaigns within those rules, focusing on clear job details, clearance level and location, with a short application path on mobile. Landing pages state the clearance required, so unqualified applicants filter themselves out.',
      'Beyond Northern Virginia, Hampton Roads has a large military community around Norfolk, Virginia Beach and Newport News, with shipbuilding and defense suppliers nearby. Movers, property managers and home services there often serve military families relocating to the area. For PPC management in Virginia, we run separate campaigns for Hampton Roads, Richmond and Northern Virginia, since costs and search habits differ.',
      'For B2B contractors, Google\'s Customer Match and Meta\'s custom audiences can use your own lists of past contacts, where you have consent, to show ads to people already in the buying process. That can support a bid, an industry event or a capability briefing without broad spending. Lists are refreshed before each push so people who have left an agency drop out.',
      'Virginia\'s Consumer Data Protection Act gives residents the right to opt out of targeted advertising. If your business meets its thresholds, your site\'s opt-out options should actually change what the ad tags do. We check this as part of Google Ads management for Virginia clients.',
    ],
    'points_heading' => 'Virginia campaigns we commonly run',
    'points' => [
      'Recruiting ads set up under Meta\'s employment Special Ad Category',
      'Separate campaigns for Northern Virginia, Richmond and Hampton Roads',
      'Customer Match and custom audiences built from consented contact lists',
      'Ads tied to bids, industry events and capability briefings',
      'Tracking that respects targeted advertising opt-outs',
    ],
    'faqs' => [
      [
        'q' => 'Can we target job ads by age or gender on Facebook?',
        'a' => 'No. Employment ads run under Meta\'s Special Ad Category, which removes those options. We rely on location, broad audiences and clear ad copy instead.',
      ],
      [
        'q' => 'Is the Richmond market different from Northern Virginia?',
        'a' => 'Yes. Cost per click, competitors and search terms differ, so we give each region its own campaign and budget.',
      ],
    ],
  ],
  'ads-management-wellington' => [
    'title' => 'Google Ads Management Wellington | NZ Ad Codes - NikhilWorks',
    'description' => 'Wellington Google and Meta ads for a compact market: frequency limits, focused keywords, claims checked against ASA codes and bilingual te reo Māori creative.',
    'heading' => 'Small audiences and NZ advertising codes in Wellington',
    'paragraphs' => [
      'Wellington is a compact market. Even with the Hutt Valley, Porirua and the Kāpiti Coast included, the audience for a local service is small next to Auckland. That changes how campaigns run. Meta audiences tire of the same ad quickly, so we rotate creative and set frequency limits, and on Google we focus budget on fewer, high-intent keywords rather than spreading it thin.',
      'Ads in New Zealand fall under the Advertising Standards Authority\'s codes, and the Fair Trading Act covers misleading claims. Health, financial and alcohol advertisers face extra rules. Alcohol ads, for example, must not be aimed at people under 18, and financial ads need care with any claims about returns. For Google Ads management in Wellington, we check claims, comparisons and pricing wording before launch so ads stay within the codes.',
      'Te reo Māori is widely used in Wellington, and many organisations, especially in the public and community sector, use bilingual names and messages. We can write ads that use te reo correctly, with macrons, and match the tone of your other communications. Bilingual creative suits events, education and public-good campaigns on Meta.',
      'Cruise visitors, conference delegates and event crowds bring short bursts of demand for hospitality and retail. We build campaigns around major event dates and target people who are in the city during those weeks. Outside those weeks, budgets drop back so you are not paying for an audience that is not there.',
    ],
    'points_heading' => 'What a Wellington ads plan usually includes',
    'points' => [
      'Frequency caps and creative rotation for smaller Meta audiences',
      'Focused keyword lists that make the most of limited search volume',
      'Claims and pricing checked against ASA codes and the Fair Trading Act',
      'Bilingual English and te reo Māori ads where they fit',
      'Event-based campaigns for hospitality and retail',
    ],
    'faqs' => [
      [
        'q' => 'Is the Wellington audience too small for Meta ads?',
        'a' => 'Not usually, but it changes the approach. We use broader targeting within the region, refresh creative more often and limit how many times each person sees an ad.',
      ],
      [
        'q' => 'Do our ads need to follow NZ advertising codes?',
        'a' => 'Yes. The Advertising Standards Authority\'s codes apply to online ads in New Zealand, so we review copy against them before campaigns go live.',
      ],
    ],
  ],
];
