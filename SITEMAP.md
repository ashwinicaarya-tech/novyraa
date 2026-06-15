# Novyraa - Multi-Page Site Map

## 📍 Site Navigation Structure

```
HOME (index.php)
├── Features → features.php
│   ├── Problem Statement
│   ├── Features List (6 items)
│   └── How It Works
├── Integrations → integrations.php
│   ├── 6 Integration Partners
│   └── CTA
├── Pricing → pricing.php
│   ├── Pricing Plans (3 tiers)
│   ├── FAQ
│   └── Testimonials
├── FAQ → faq.php
│   ├── Accordion FAQ
│   └── Testimonials
├── How It Works → how-it-works.php
│   ├── 3-Step Process
│   ├── Features
│   └── Integrations
├── Testimonials → testimonials.php
│   ├── 3 Customer Stories
│   └── CTA
└── About → about.php
    ├── Mission & Vision
    ├── Company Stats
    ├── Leadership Team
    └── CTA
```

## 🔗 Page Details

### Home Page (index.php)
- **URL:** `/index.php` or `/`
- **Sections:** Hero, Social Proof
- **Content:** Value proposition, key stats, trusted companies
- **CTA:** Get Started button

### Features Page (features.php)
- **URL:** `/features.php`
- **Sections:** Problem, Features, How It Works
- **Content:** 3 pain points, 6 key features, 3-step setup process
- **CTA:** Start Free button

### Pricing Page (pricing.php)
- **URL:** `/pricing.php`
- **Sections:** Pricing Plans, FAQ, Testimonials
- **Content:** 3 pricing tiers (Starter/Pro/Enterprise), Q&A, customer reviews
- **CTA:** Get Started / Talk to Sales

### Integrations Page (integrations.php)
- **URL:** `/integrations.php`
- **Sections:** Integrations, CTA
- **Content:** 6 major integration partners (Slack, Notion, Discord, GitHub, Zapier, Google Drive)
- **CTA:** Ready to automate?

### FAQ Page (faq.php)
- **URL:** `/faq.php`
- **Sections:** FAQ Accordion, Testimonials
- **Content:** 4 common questions, 3 customer testimonials
- **CTA:** Get Started

### How It Works Page (how-it-works.php)
- **URL:** `/how-it-works.php`
- **Sections:** How It Works, Features, Integrations
- **Content:** 3-step process, features list, integration options
- **CTA:** Ready to automate?

### Testimonials Page (testimonials.php)
- **URL:** `/testimonials.php`
- **Sections:** Customer Stories, CTA
- **Content:** 3 detailed customer testimonials
- **CTA:** Join 50,000+ teams

### About Page (about.php)
- **URL:** `/about.php`
- **Sections:** About, Stats, Leadership Team
- **Content:** Company mission & vision, key metrics, 3 team members
- **CTA:** Ready to automate?

## 🔀 Navigation Paths

### Main Navigation (Header)
- **Desktop:** Features, Integrations, Pricing, FAQ, About
- **Mobile:** Expandable menu with same links

### Footer Navigation

**Product Section:**
- Features → features.php
- Integrations → integrations.php
- Pricing → pricing.php
- Changelog → #
- Status → #

**Resources Section:**
- How It Works → how-it-works.php
- Features → features.php
- API Reference → #
- Blog → #
- Community → #

**Company Section:**
- About → about.php
- Careers → #
- Press → #
- Privacy → #
- Terms → #

## 🎯 User Journey

### New Visitor Flow
1. Lands on Home (index.php)
2. Views hero and social proof
3. Clicks "Get Started" → Login/Signup
4. Or explores Features → Pricing → Signup

### Feature Explorer Flow
1. Home (index.php)
2. Features (features.php) - See what's possible
3. How It Works (how-it-works.php) - Understand the process
4. Pricing (pricing.php) - Choose a plan
5. Signup

### Research-Heavy Flow
1. Home (index.php)
2. About (about.php) - Learn about company
3. Features (features.php) - What do they offer
4. Integrations (integrations.php) - Tools that work
5. Testimonials (testimonials.php) - Social proof
6. FAQ (faq.php) - Get answers
7. Pricing (pricing.php) - Plan options
8. Signup

## 📱 Responsive Design
- All pages use Bootstrap 5.3 grid system
- Mobile menu collapses on smaller screens
- Touch-friendly buttons and navigation
- Optimized for mobile-first experience

## 🔐 Authentication Pages
- **login.php** - User login form (POST handler)
- **signup.php** - User registration form (POST handler)
- **logout.php** - Session cleanup (redirects to home)
- **dashboard.php** - Protected user dashboard

## 📊 Page Performance Tips

1. **Link Consistency** - All pages use same header/footer
2. **Content Reuse** - Include files reduce duplication
3. **Fast Load Times** - Minimal PHP processing per page
4. **SEO Friendly** - Proper page titles and meta tags
5. **User Friendly** - Clear navigation and CTAs

## 🚀 Adding New Pages

To add a new page:

```php
<?php
session_start();
require_once('include/common.php');

$page_title = 'Page Title - Novyraa';
require_once('include/header.php');
?>

<!-- Your Content Here -->
<?php require_once('include/section.php'); ?>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
```

Then add navigation links in:
- `include/header.php` - Desktop & mobile menus
- `include/footer.php` - Footer links

---

**Last Updated:** 2025
