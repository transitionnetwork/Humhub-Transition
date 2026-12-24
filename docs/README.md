# Transition Movement

HumHub module for the [Transition Movement](https://transitionnetwork.org/) It is used on [vive.transitiontogether.org.uk](https://vive.transitiontogether.org.uk/s/transition-together/) You can preview the theme there. If you would like to support further development you could [donate here](https://opencollective.com/transition-platform)

## Overview

- Theme based on Clean Theme 2.7 (HumHub 1.20)
- People directory: a pastel cover for the people without a banner image
- Users don't edit their profile tags (they are set by the module, see "Space hosts"): "My Profile" has no "Tags" tab
- On account creation, add membership to the spaces chosen for the user's region (profile field with the internal name `region`, Administration > Users > Default spaces)
- Possibility to specify a specific group with `Module::$spaceHostsGroupId` to sync all admin users of all spaces with the members of this group (see in configuration) and the members of the related default spaces (space members removal after group member removal).
- Content sub-menu: Move "Report" entry to the top
- Admin access to user DM's (Administration > Users > Conversations): a table to search and sort the conversations, each one readable in a dialog
- Each time the `members_map` table is updated (add, delete, change), update the User Profile field with internal name `Module::$profileFieldLatLngInternalName` with the new Lat/Lng. If not empty, use `lat_user` and `lng_user`. If empty, use `lat_zip_city` and `lng_zip_city`

### Space hosts (Space admin or moderators)

- Sync with the members of a specific group
- For each space where the user is a host, a tag of the space name is attached to the user account

In the file `config/common.php`:
```php
...
    'modules' => [
        ...
        'transition' => [
            'spaceHostsGroupId' => 123, // The group ID for space admins
        ],
        ...
    ],
...
```

For the first sync, go to https://your-humhub.tld/transition/admin/sync-all-space-admins to add a full sync to the cron job

### Embeddable pages

Without the page layout, for an `iframe` on a third-party site: `/transition/embed/calendar`, `/transition/embed/space-stream?url=<space URL>`, `/transition/embed/profile?username=<username>` (or `?email=`), `/transition/embed/mail-conversation-sidebar` and `/transition/embed/notification-overview` (the last two for logged-in users).

### Login with the SSO only

The theme's SCSS (`themes/Transition/scss/_theme.scss`) hides the local login and registration forms. With HumHub 1.20, the user module can do it without CSS, in `config/common.php`:

```php
    'modules' => [
        'user' => [
            'showLoginForm' => false,
        ],
    ],
```

## Installation

1. Clone [source](https://github.com/transitionnetwork/Humhub-Transition) in `protected/modules`.
2. Enable the module
3. Set the module as default -> Users -> Always activated

## Configuration

Enable the module in a space and go the module's settings.
