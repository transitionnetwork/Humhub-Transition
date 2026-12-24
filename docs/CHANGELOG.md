Changelog
=========

2.2.0 (Unreleased)
------------------

> Update Clean Theme to 2.7.0 first

- Chg: Requires HumHub 1.20 and Clean Theme 2.7.0
- Enh: Administration > Users > Conversations: search and sort the conversations, read them in a dialog
- Enh: Administration > Users > Default spaces warns about unsaved changes
- Chg: "My Profile" has no "Tags" tab: the module sets the profile tags
- Fix: Space hosts keep their other profile tags, and renaming a space renames its tag
- Fix: "Report" is at the top of the content menu again
- Fix: The embeddable notification overview shows the HumHub 1.20 one (filters, "Show more")
- Chg: HumHub 1.20 look (theme, people cards, stream events, embeds); page background in light mode only
- Enh: README: the embeddable pages and the login with the SSO only
- Enh: Unit tests
- Fix: The embedded profile shows only active users whose profile the visitor may see

2.1.0 (Unreleased)
------------------

> In your configuration, rename `spaceAdminsGroupId` to `spaceHostsGroupId`; the theme is renamed `Transition`: check that it is the active theme

- Enh: Move custom SCSS to the theme
- Fix: Compatibility with HumHub 1.19
- Chg: Rename `Module::$spaceAdminsGroupId` to `Module::$spaceHostsGroupId`
- Cgh: Space hosts are now Space admins and moderators (they were only admins before)
- Enh: Allocate user header colour if not user-selected - https://helpdesk.transition-space.org/conversation/1427?folder_id=23
- Chg: Rename theme to `Transition`
- Enh: Migration to BS5 and HumHub 1.18
- Enh: Content sub-menu: Move "Report" entry to the top - https://helpdesk.transition-space.org/conversation/1661?folder_id=23
- Chg: Profiles embeddable on third party sites: expand to include full text - https://helpdesk.transition-space.org/conversation/291?folder_id=23
- Fix: Calendar event wall entry for 1.18 - https://helpdesk.transition-space.org/conversation/1689?folder_id=23
- Enh: Add admin access to user DM's - https://helpdesk.transition-space.org/conversation/1660?folder_id=23 
- Enh: add a new Event in the transition module:
  Each time the `members_map` table is updated (add, delete, change), update the User Profile field with internal name `Module::$profileFieldLatLngInternalName` with the new Lat/Lng.
  If not empty, use `lat_user` and `lng_user`. If empty, use `lat_zip_city` and `lng_zip_city`
- Enh: Automated code refactoring for HumHub 1.19 using Rector

2.0 (July 12, 2024)
--------------------
- Chg: Remove `'sort' => 'older'` for the "Spaces" top menu entry
- Enh: Added `transition/embed/mail-conversation-sidebar`
- Enh: Added `transition/embed/notification-overview`
- Cgh #1041: Changed @background-color-page to #f0f2f5'
- Cgn #1232: Darken space description in the Space directory
- Enh #1260: Space stream page to be embedded
- Enh: New theme version 2 for Clean Theme version 2

1.7.1 (Nov 27, 2023)
--------------------
- Enh #809: When creating an event, better visibility of the timezone

1.7.0 (Nov 23, 2023)
--------------------
- Enh #840: Region selection multi-select

1.6.1 (Nov 7, 2023)
--------------------
- Fix: when `region` profile field does not exist

1.6 (Nov 1, 2023)
--------------------
- Enh: Added https://github.com/humhub/calendar/issues/371 to theme

1.5 (Oct 9, 2023)
--------------------
- Enh: Added profile embed page
- Enh: CSS updated with Clean Theme v1.5.1 & HumHub 1.15

1.4 (June 19, 2023)
--------------------
- Chg: Removed after registration page (now included in the `registration` module)

1.3.3 (April 29, 2023)
--------------------
- Enh: CSS updated with Clean Theme v1.4.2

1.3.2 (April 29, 2023)
--------------------
- Enh: Added timezone/location and language to account creation workflow

1.3.1 (March 16, 2023)
--------------------
- Enh: Hide users setting profile tags field (https://helpdesk.transition-space.org/conversation/36)

1.3.0 (March 6, 2023)
--------------------
- Enh: Possibility to specify a specific group with `Module::spaceAdminsGroupId` to sync all admin users of all spaces with the members of this group

1.2.1 (December 3, 2022)
--------------------
- Fix: The link for the button "I\'m done, show me the list of spaces I can join!" (in the page to upload a profile image) is now the return URL (the first URL where the user went before logging in and creating his account)

1.2 (November 22, 2022)
--------------------
- Enh: Added `themes/Transition/views/space/membership/requestMembership.php` allowing to edit request to join

1.1 (October 29, 2022)
--------------------
- Enh: Change the "Spaces" top menu button URL to add a filter showing oldest spaces first

1.0.1 (October 13, 2022)
--------------------
- Chg: Theme compiled for HumHub 1.12

1.0 (April, 27, 2022)
--------------------
- Enh: Initial commit
