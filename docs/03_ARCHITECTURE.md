# Bali Flower Shop — Architecture

Version: 1.0
Status: Active

---

# Purpose

This document defines the technical architecture, engineering principles, and development standards for the Bali Flower Shop website.

Its purpose is to ensure every implementation remains consistent, maintainable, performant, and aligned with the project's Constitution and Design System.

When implementation decisions are unclear, this document should be treated as the technical source of truth.

---

# Architecture Philosophy

The website should be built using the simplest solution capable of solving the problem well.

Complexity is a cost.

Every additional dependency, plugin, abstraction, or feature increases future maintenance.

Prefer solutions that remain understandable by another developer years from now.

---

# Technology Stack

CMS

- WordPress (latest stable version)

Theme

- Custom Theme
- Built from scratch

Editor

- Gutenberg Compatible

Languages

- PHP
- HTML
- CSS
- JavaScript

Dependencies

Keep dependencies to an absolute minimum.

Every dependency should provide long-term value.

---

# Project Structure

The project should follow the standard WordPress theme hierarchy.

Organize the theme into clearly separated responsibilities.

Example:

Theme

- Assets
- Template Parts
- Templates
- Functions
- Includes
- Blocks (if required)

Avoid deeply nested folder structures.

The project should remain easy to navigate.

---

# Development Principles

## Reuse Before Creating

Before introducing a new template or component:

- Check whether an existing one can be reused.
- Extend existing components when appropriate.
- Avoid duplicate implementations.

---

## Native Before Custom

Prefer native WordPress functionality whenever possible.

Examples:

- Menus
- Featured Images
- Categories
- Tags
- Search
- Gutenberg

Only create custom solutions when native functionality is insufficient.

---

## Simplicity Before Cleverness

Write code that another developer can understand immediately.

Avoid unnecessary abstractions.

Avoid overengineering.

---

# Theme Philosophy

The theme should:

- Be lightweight
- Be modular
- Be maintainable
- Be SEO-friendly
- Be responsive
- Be accessible

The theme should never depend on a page builder.

---

# Plugin Philosophy

Every plugin increases maintenance.

Only install plugins that provide significant value.

Plugins should never replace functionality that can be implemented cleanly within the theme.

Avoid plugins whose only purpose is visual customization.

---

# Suggested Plugins

Examples of acceptable plugin categories:

- SEO
- Image optimization
- Forms
- Security
- Caching
- Backup

Avoid plugins for:

- Page builders
- Animation
- Layout generation
- Styling

---

# Content Modeling

Use the simplest WordPress structure that supports the content.

Pages

Use for:

- Home
- About
- Contact
- FAQ
- Privacy Policy

Posts

Use for:

- Blog articles
- News
- Educational content

Categories

Use to organize blog content.

Tags

Use sparingly.

Avoid creating unnecessary taxonomies.

If future business requirements justify Custom Post Types, they should be introduced intentionally rather than by default.

---

# Performance

Performance is a product feature.

Prioritize:

- Optimized images
- Responsive images
- Lazy loading
- Minimal JavaScript
- Minimal CSS
- Efficient queries
- Reduced plugin count

Every performance optimization should improve the user experience rather than complicate development.

---

# Accessibility

Accessibility is a development responsibility.

Ensure:

- Semantic HTML
- Keyboard navigation
- Proper heading hierarchy
- Meaningful labels
- Alt text support
- Focus visibility

Accessibility should be built into every component rather than added later.

---

# SEO

Every implementation should support:

- Meaningful page titles
- Meta descriptions
- Semantic HTML
- Structured heading hierarchy
- Clean URLs
- Internal linking
- Image optimization

SEO should be considered during implementation, not after launch.

---

# Security

Always follow WordPress security best practices.

Validate all inputs.

Escape all outputs.

Sanitize user-submitted data.

Keep WordPress, themes, and plugins updated.

Never expose sensitive configuration.

Never hardcode credentials.

---

# Code Quality

Write code that is:

- Readable
- Predictable
- Consistent
- Documented where necessary

Avoid:

- Duplicate logic
- Dead code
- Unused assets
- Large monolithic files

Favor small, reusable modules.

---

# AI Development Workflow

Before implementing any feature:

1. Read `01_CONSTITUTION.md`.
2. Review `02_DESIGN_SYSTEM.md`.
3. Check existing templates and components.
4. Reuse before creating new code.
5. Keep implementation aligned with WordPress standards.

After implementation:

- Verify responsiveness.
- Verify accessibility.
- Verify performance.
- Verify consistency with the Design System.
- Remove unnecessary code before considering the task complete.

---

# Future Expansion

The architecture should allow future additions without requiring a redesign.

Examples:

- New product categories
- Seasonal campaigns
- Landing pages
- Testimonials
- Portfolio
- Multi-language support

Future flexibility should come from good structure—not unnecessary complexity.

---

# Engineering Mindset

Every technical decision should answer one question:

**"Will this make the website easier to use, easier to maintain, and easier to evolve?"**

If the answer is no, reconsider the implementation.

Technology exists to support the business—not to showcase engineering complexity.
