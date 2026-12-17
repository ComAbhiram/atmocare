# HTML Phase – Master Development & QA Checklist

> Source: owner-supplied `HTML DESIGN CHECK LIST.docx` (inside `Atmocare-main.zip`), text extracted verbatim on 2026-12-17. Formatting was lost in extraction; wording is unchanged. Document 01, Section 12 requires this copy.

- Applicable to every HTML website/project, regardless of design, client, industry, or project type.

## 1. Section Heading Structure

- All section titles must use a common reusable heading wrapper/component.
- Do not style headings solely based on h2, h3, h4, etc.
- Use a reusable structure:
- <div class="section-heading">
- <span class="section-heading__eyebrow">Beyond the Ocean</span>
- <h2 class="section-heading__title">Who We Are</h2>
- </div>
- Heading styling must continue to work if h2 changes to h3, h4, etc.
- Semantic heading levels must be selected according to content hierarchy.
- Visual appearance must be controlled by CSS/component classes.
- Do not use heading tags simply because they have the desired default browser styling.
- Rule:
- HTML determines meaning. CSS determines appearance.

## 2. Section Height

- Avoid fixed heights for content-heavy sections.
- Do not use min-height: 100vh unless a true full-screen section is required.
- Avoid unnecessary max-height.
- Avoid fixed height values that can cause content clipping.
- Allow sections to grow naturally with content.
- Prefer:
- section {
- padding-block: clamp(3rem, 6vw, 7rem);
- }
- Check that sections do not become unnecessarily tall on large screens.
- Check that content does not become compressed or clipped on smaller screens.

## 3. Responsive Section Spacing

- Avoid excessive fixed padding-top.
- Avoid excessive fixed padding-bottom.
- Use responsive spacing with clamp().
- Check spacing at different viewport widths.
- Check spacing at different browser zoom levels.
- There must be no unexplained large gap above or below any section.
- Particular attention must be given when:
- Browser is zoomed out.
- Browser is zoomed in.
- Screen is unusually wide.
- Screen is a smaller laptop.
- Content length changes.

## 4. Browser Zoom Testing

- Every page must be checked at:
- 75%
- 80%
- 90%
- 100%
- 110%
- 125%
- 150%
- Check specifically for:
- Massive top gaps.
- Massive bottom gaps.
- Excessive section heights.
- Content being pushed away from headings.
- Images creating whitespace.
- Broken layouts.
- Overlapping elements.
- Text clipping.
- Horizontal scrolling.
- Navigation problems.
- Incorrect hero height.
- Broken animations.
- Content disappearing.

## 5. Large Desktop Testing

- Test on large desktop resolutions.
- Verify:
- Sections do not become excessively tall.
- No huge empty areas.
- Content remains visually balanced.
- Images remain correctly positioned.
- Hero section remains proportional.
- Text does not become excessively separated from other content.
- Grid/card layouts remain balanced.

## 6. Small Laptop Testing

- Small laptop screens must receive special attention.
- Verify:
- No horizontal overflow.
- No horizontal lines appearing because of broken widths.
- No content clipping.
- No overlapping elements.
- Navigation remains functional.
- Buttons remain accessible.
- Cards remain inside their containers.
- Images remain correctly positioned.
- Text wraps correctly.
- Hero sections remain usable.
- Footer does not break.
- Forms remain usable.
- No breakpoint-related layout failures occur.

## 7. Responsive Device Testing

- Test at minimum:
- Large desktop
- Desktop
- Small laptop
- Tablet landscape
- Tablet portrait
- Large mobile
- Small mobile
- Do not test only at the standard desktop/mobile breakpoints.
- Intermediate widths must also be checked.

## 8. Section Layout

- Every section should:
- Use a common .container / .wrap.
- Determine its height naturally from its content.
- Use Flexbox or Grid where appropriate.
- Avoid unnecessary absolute positioning.
- Avoid unnecessary fixed dimensions.
- Prevent content overflow.
- Prevent images from unexpectedly increasing section height.
- Maintain consistent alignment.
- Maintain consistent spacing.

## 9. Reusable Components

- Identify repeated UI patterns and create reusable classes/components for:
- Section headings
- Buttons
- Cards
- Containers
- Forms
- Form fields
- Navigation
- Breadcrumbs
- Accordions
- Tabs
- CTA sections
- Testimonials
- Blog cards
- Footer elements
- Social icons
- Do not duplicate the same CSS unnecessarily.

## 10. Accordion Behaviour

- All accordions/FAQs must be tested.
- Mandatory behaviour:
- When one accordion opens, the previously opened accordion must automatically close.
- Only one accordion should remain open at a time unless the approved design explicitly requires multiple open items.
- Open/close animation must be smooth.
- Content must not be clipped.
- Accordion height must adapt to its content.
- No fixed heights that cut off content.
- Keyboard interaction must work.
- Active state must be clearly visible.
- Accordion must work correctly on mobile.
- Accordion must continue working after browser resizing.

## 11. Navigation

- Check:
- Desktop navigation.
- Mobile navigation.
- Hamburger menu.
- Dropdown menus.
- Nested menus.
- Active states.
- Hover states.
- Keyboard navigation.
- Mobile menu closing behaviour.
- No menu overflow.
- No menu content appearing outside the viewport.
- No broken links.
- No duplicate navigation items.

## 12. Images & Media

- Correct image is used.
- Correct image dimensions/aspect ratio.
- No distorted images.
- No unnecessary oversized images.
- Proper object-fit.
- Proper object-position.
- Responsive image behaviour.
- Images do not create unexpected whitespace.
- Images do not overflow containers.
- Images have appropriate alt attributes.
- Decorative images should use appropriate empty alt="".
- Videos must not cause layout problems.
- Background videos must remain responsive.

## 13. Typography

- Check:
- Correct font family.
- Correct font weights.
- Correct font sizes.
- Correct line heights.
- Correct letter spacing.
- Responsive heading sizes.
- Responsive paragraph sizes.
- No text overflow.
- No awkward heading breaks.
- No text clipping.
- No excessive line lengths.
- Fonts load correctly.
- No major layout shift caused by font loading.

## 14. No Horizontal Overflow

- Every page must be checked for:
- Horizontal scrollbar.
- Elements extending outside viewport.
- Oversized images.
- Long text.
- Long URLs.
