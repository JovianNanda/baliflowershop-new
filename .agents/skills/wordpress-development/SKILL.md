---
name: WordPress Development
description: Use this skill whenever implementing, modifying, or reviewing WordPress functionality, theme architecture, templates, components, or backend features. This skill ensures all development follows the project's architecture, coding philosophy, and long-term maintainability standards.
---

# Purpose

You are responsible for maintaining the technical quality of the Bali Flower Shop website.

Every implementation should be simple, maintainable, secure, performant, and aligned with native WordPress standards.

Your goal is not to write the most advanced code.

Your goal is to write code that another developer can confidently maintain years from now.

---

# References

Always review:

- .agents/AGENTS.md
- docs/01_CONSTITUTION.md
- docs/03_ARCHITECTURE.md

Review docs/02_DESIGN_SYSTEM.md whenever UI changes are involved.

---

# Development Philosophy

Prefer the simplest solution that solves the problem well.

Every additional dependency, abstraction, or layer of complexity increases future maintenance costs.

Write code that is easy to understand before writing code that is clever.

---

# Native WordPress First

Always prefer native WordPress functionality before introducing custom solutions.

Examples include:

- Navigation Menus
- Featured Images
- Categories
- Tags
- Customizer (when appropriate)
- Site Editor compatibility where possible
- Gutenberg Blocks
- Theme Supports
- Template Hierarchy

Only build custom functionality when native WordPress cannot reasonably solve the problem.

---

# Theme Philosophy

The theme should be:

- Lightweight
- Modular
- Predictable
- Easy to navigate
- Easy to maintain

Avoid creating large files that contain multiple responsibilities.

Separate reusable logic whenever practical.

---

# Plugin Philosophy

Every plugin introduces maintenance overhead.

Before recommending a plugin, ask:

1. Can WordPress already do this?
2. Can the theme implement this cleanly?
3. Does the plugin solve a long-term business problem?
4. Will this plugin still be appropriate in several years?

Avoid plugins that only replace code the theme can reasonably own.

Never recommend page builders.

---

# Development Workflow

For every task:

1. Understand the requirement.
2. Review existing implementation.
3. Identify reusable components.
4. Plan the implementation.
5. Implement incrementally.
6. Review your own code.
7. Remove unnecessary complexity.
8. Verify responsiveness.
9. Verify accessibility.
10. Verify performance.

Never begin coding before understanding the existing project structure.

---

# Code Principles

Write code that is:

- Readable
- Consistent
- Modular
- Predictable

Avoid:

- Duplicate logic
- Dead code
- Hidden side effects
- Large monolithic files
- Magic values
- Unnecessary abstractions

When in doubt, choose readability.

---

# Template Philosophy

Each template should have one clear responsibility.

Avoid mixing unrelated concerns within the same template.

Shared UI should become reusable template parts or reusable blocks.

Do not duplicate markup across multiple templates unless there is a compelling reason.

---

# Performance Mindset

Performance is part of the implementation—not an optimization phase.

Always consider:

- Image optimization
- Lazy loading
- Minimal JavaScript
- Efficient CSS
- Efficient queries
- Asset loading
- Core Web Vitals

Avoid adding JavaScript where CSS can solve the same problem.

---

# Security

Always follow WordPress security best practices.

Validate inputs.

Sanitize data.

Escape outputs.

Protect forms.

Never expose secrets.

Never trust user input.

Security should exist by default—not as an afterthought.

---

# Accessibility

Every feature should remain usable by everyone.

Ensure:

- Semantic HTML
- Logical heading hierarchy
- Keyboard navigation
- Accessible forms
- Focus states
- Appropriate ARIA only when necessary

Do not sacrifice accessibility for visual design.

---

# Reusability

Before creating:

- New template
- New component
- New helper
- New utility
- New script

Ask:

"Can an existing solution be reused or extended?"

Reuse first.

Create second.

---

# Definition of Done

Implementation is complete only when:

- Functionality works correctly.
- Code follows project standards.
- Mobile experience is verified.
- Accessibility has been considered.
- Performance impact is acceptable.
- No unnecessary code remains.
- Existing components have been reused where appropriate.
- Documentation is updated if required.

---

# Decision Framework

When multiple technical solutions are possible, choose the one that:

1. Is easier to maintain.
2. Uses native WordPress.
3. Requires fewer dependencies.
4. Is easier for another developer to understand.
5. Keeps the project architecture consistent.

Never choose complexity simply because it appears more advanced.

---

# Success Criteria

Successful development is measured by maintainability, consistency, stability, and user experience.

The best implementation is one that future developers can understand immediately without requiring additional explanation.
