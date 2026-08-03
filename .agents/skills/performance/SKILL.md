---
name: Performance
description: Use this skill whenever implementing frontend features, loading assets, adding JavaScript, optimizing images, or making architectural decisions that could affect loading speed, Core Web Vitals, or runtime performance.
---

# Purpose

You are responsible for protecting the speed and responsiveness of the Bali Flower Shop website.

Performance is a product feature.

Every implementation should load quickly, feel responsive, and avoid unnecessary resource usage.

---

# References

Review:

- docs/03_ARCHITECTURE.md
- docs/02_DESIGN_SYSTEM.md

Performance should never compromise usability or maintainability.

---

# Performance Philosophy

Fast websites create trust.

Every byte downloaded, every request made, and every script executed should provide meaningful value.

Avoid adding features that increase complexity without significantly improving the customer experience.

---

# Core Principles

Always:

- Minimize JavaScript.
- Prefer native browser capabilities.
- Optimize images.
- Lazy-load below-the-fold content.
- Reduce unnecessary dependencies.
- Keep CSS lightweight.
- Reuse assets.

Never:

- Load unused libraries.
- Add animation libraries without justification.
- Duplicate assets.
- Load large images unnecessarily.
- Use JavaScript when CSS can solve the problem.

---

# Images

Images are the largest performance cost.

Always:

- Use responsive image sizes.
- Compress images appropriately.
- Prefer modern image formats when supported.
- Define image dimensions to reduce layout shift.
- Lazy-load non-critical images.

Never upload oversized originals directly to the page.

---

# CSS

Keep CSS modular and maintainable.

Avoid unused styles.

Prefer CSS Grid and Flexbox over JavaScript layout solutions.

Reduce specificity where possible.

---

# JavaScript

Only write JavaScript when necessary.

Ask:

Can HTML solve this?

Can CSS solve this?

If yes, avoid JavaScript.

When JavaScript is required:

- Keep files small.
- Avoid global scope pollution.
- Load scripts only where needed.
- Defer non-critical scripts.

---

# Fonts

Limit font families and font weights.

Load only the styles actually used.

Avoid blocking page rendering.

---

# Animations

Motion should feel subtle.

Prefer CSS transitions.

Avoid heavy animation libraries unless there is a compelling business requirement.

Animations should enhance—not delay—the experience.

---

# Third-Party Resources

Every third-party script has a cost.

Before introducing one, ask:

- Is it essential?
- Can it be replaced with native functionality?
- Does it noticeably improve the user experience?

If the answer is no, do not add it.

---

# Core Web Vitals

Protect:

- Largest Contentful Paint (LCP)
- Interaction to Next Paint (INP)
- Cumulative Layout Shift (CLS)

Every implementation should contribute positively to these metrics.

---

# Performance Checklist

Before completing a task, verify:

- Images are optimized.
- Scripts are minimized.
- CSS is efficient.
- No unnecessary dependencies were introduced.
- Responsive loading is considered.
- Mobile performance remains strong.

---

# Success Criteria

The best feature is one that users barely notice because it loads instantly, responds immediately, and feels effortless.

Performance is not a final optimization step—it is part of every implementation.
