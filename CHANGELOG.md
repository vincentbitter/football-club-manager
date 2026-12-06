# Changelog

All notable changes to this project will be documented in this file.

## [0.34.0] - 2026-12-06

### 🐛 Bug Fixes

- Order schedule on date.
- Previews of result and schedule blocks in Gutenberg editor.

## [0.33.0] - 2026-12-01

### 🚀 Features

- Add match status and show current score.
- Show canceled matched in ical subscription.

### ⚙️  Miscellaneous Tasks

- Upgrade 3rd party packages.

## [0.32.0] - 2026-10-29

### 🚀 Features

- Add matches to pool.

### 🐛 Bug Fixes

- Use correct post type to create new competition.
- Store pool as parent for match.
- Plugin Check findings.
- Sort pools in dropdown on match form.

## [0.31.0] - 2026-10-23

### 🚀 Features

- Add pools to competitions.

### 🐛 Bug Fixes

- Move competition name to metabox.
- Team was created instead of competition.
- Set post ID in classes when auto-saving.
- Do not allow changing competitions to draft status.

## [0.30.0] - 2026-10-15

### 🐛 Bug Fixes

- Show results if home team didn't score.

## [0.29.0] - 2026-10-08

### 🚀 Features

- Use translations from GlotPress.
- Add competitions management.
- Hook for add-ons to add extra menu items.

### 🐛 Bug Fixes

- Broken image search.

## [0.28.0] - 2026-10-06

### 🐛 Bug Fixes

- Teams should not hide other search results.

### 🧪 Testing

- Tested with WordPress 7.1.

## [0.27.0] - 2026-09-17

### 🚀 Features

- Filter home/away matches in schedule.

### 🐛 Bug Fixes

- Show team names in editor preview.

## [0.26.0] - 2026-08-30

### 🐛 Bug Fixes

- Calendar subscription buttons not working.

## [0.25.0] - 2026-08-29

### 🚀 Features

- ICal feeds for each team with upcoming matches.
- Show calendar subscription buttons on team schedule.

### 🐛 Bug Fixes

- Editor for team-related blocks.

## [0.24.0] - 2026-08-07

### 🐛 Bug Fixes

- Don't show match title as team name if no team is assigned.
- Team sorting issue.

## [0.23.0] - 2026-07-17

### 🐛 Bug Fixes

- Make links in Teams block work.

## [0.22.0] - 2026-07-16

### 🚀 Features

- Age category and gender fields for teams. (#5)
- Team block to show a list of teams, including filter options.

### 🐛 Bug Fixes

- Show correct value for 'mixed' teams in overview.

### ⚙️  Miscellaneous Tasks

- Use static version for git-cliff in to solve release issue.

## [0.21.0] - 2026-07-01

### 🐛 Bug Fixes

- Do not send daily summary if notifications is set to immediately.
- Do not show "printed on" line in notification email.
- Use website timezone to calculate age.
- Include also empty extra fields in notification email.

## [0.20.0] - 2026-06-23

### 🐛 Bug Fixes

- Duplicate notification sent when timezone is not UTC.
- Store type and subtype in signup edit form.
- Store extra fields in signup edit form.

## [0.19.0] - 2026-06-19

### 🚀 Features

- User interface for Extra Fields configuration.
- Send e-mail notifications on sign up. (#3)

### 🐛 Bug Fixes

- Plugin Check findings on print signup page.
- Use enums to ensure translations.

### 🎨 Styling

- Print signup layout improved.

## [0.18.0] - 2026-05-25

### 🐛 Bug Fixes

- Error on import screen.

## [0.17.0] - 2026-05-25

### 🐛 Bug Fixes

- Include endpoints in release package.

## [0.15.0] - 2026-05-25

### 🚀 Features

- Import tool for birthdays.
- Print signup forms.

### 🐛 Bug Fixes

- Plugin Check findings.
- Include endpoints in release package.

### 🧪 Testing

- Tested with WordPress 7.0.

## [0.14.0] - 2026-05-05

### 🚀 Features

- Assign referee to a match

### 🐛 Bug Fixes

- Matches didn't show up in schedule widgets

## [0.13.0] - 2026-04-16

### 🚀 Features

- Nationality and emergency contact number in signup form
- Birthdays for others than players and volunteers

## [0.12.0] - 2026-04-10

### 🚀 Features

- Find team page when searching on player name
- Signup Form block so new players and volunteers can sign up

## [0.11.0] - 2026-02-08

### 🐛 Bug Fixes

- Add missing NL translations
- Add missing translations in editor

### 🚜 Refactor

- Load settings class from plugin file

## [0.10.0] - 2026-02-08

### 🚀 Features

- Compatible with WordPress 6.9
- Date of birth for players, including privacy settings
- Birthdays block showing today's birthdays
- Volunteers management

## [0.9.0] - 2025-11-25

### 🐛 Bug Fixes

- Show preview content in block editor.

### 📚 Documentation

- Improve readme.

### 🎨 Styling

- Support mobile/tablet view for match results and schedule blocks.

## [0.8.0] - 2025-11-19

### 🚀 Features

- Results block showing recent matches.
- Schedule block showing upcoming matches.

### 🐛 Bug Fixes

- Sort matches by time instead of date only.
- Only show results when scores are available.
- Show labels in block editor for showing elements on team page.
- Security findings by plugin check.

## [0.7.0] - 2025-11-03

### 🚀 Features

- Upcoming matches component.
- Match results component.
- Add upcoming matches and recent results to team page.

## [0.6.0] - 2025-08-17

### 🚀 Features

- Team Players block on team page and in Block Editor.

### 🚜 Refactor

- Move assets to public folder.

### ⚙️  Miscellaneous Tasks

- Lower minimum PHP version requirement to 7.4.
- Use wp-scripts plugin-zip to create release file.

## [0.5.0] - 2025-08-17

### 🚀 Features

- Release to Wordpress.org Plugin Directory.

## [0.4.0] - 2025-08-08

### 🐛 Bug Fixes

- Mistake in Dutch translations.

### 🚜 Refactor

- Use unique function names to avoid conflicts with other plugins.

## [0.3.0] - 2025-07-17

### 🐛 Bug Fixes

- Nonce validation error on creating new players or matches.

## [0.2.0] - 2025-07-16

### 🚀 Features

- Allow bulk import tools to skip meta box handling.

### 🐛 Bug Fixes

- Zip-file renamed to football-club-manager.zip (without version number), so plugin will end in the correct folder.
- Required version set to 6.8 (major) instead of 6.8.1.
- Limit handling meta box updates to specific post types.
- *(security)* Improve nonce validation logic in match and player meta boxes.
- Remove .editorconfig from release.

### 🚜 Refactor

- Use own dashboard code instead of depending on core dashboard.php.
- Prefix renamed from cfm to cfmanager, to avoid conflicts with other plugins.

### ⚙️  Miscellaneous Tasks

- Editor config file added for consistent coding

## [0.1.0] - 2025-07-03

### 📚 Documentation

- Create changelog

### ⚙️  Miscellaneous Tasks

- Create GitHub release


