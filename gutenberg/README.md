# MK Service Card

Personal, AI-assisted Gutenberg practice project for Muhammad Khezar. Runtime testing and personal code review are pending.

## Install
Copy the mk-service-card directory from plugin/ into wp-content/plugins/ on a disposable WordPress 6.3+ installation with PHP 7.4+. Activate MK Service Card and insert the block in the block editor. Use the inspector to change the heading, description, optional link and appearance.

## QA checklist
- Confirm block insertion, save and reload without validation errors.
- Check both variants on the editor and front end.
- Confirm invalid or unsafe URLs do not render as links.
- Test keyboard navigation, mobile widths and long text.
- Review the PHP and JavaScript before production use.

The GitHub Pages demo is a static simulation, not a WordPress runtime.
