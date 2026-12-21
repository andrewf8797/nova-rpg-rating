# RPG Rating for Nova 2.7

Shows your [RPG Rating](https://rpgrating.com) image on your sim's front page.
Choose the levels and the position in the admin area; no code to paste.

## Install

1. Upload the `rpg_rating` folder to `application/extensions/`
   so you end up with `application/extensions/rpg_rating/init.php`.
2. Open `application/config/extensions.php` and add this line:

```php
$config['extensions']['enabled'][] = 'rpg_rating';
```

3. Log in to the admin area and reload any page. An **RPG Rating** link appears under
   **Manage Extensions**. Choose Language, Sex and Violence, then save.

## Positions

- **Top of the page**
- **After the welcome message** (the default, and the fallback)
- **Bottom of the page**
- **Footer**
- **Custom**: type `{rpg_rating}` in your welcome message or your skin's front page file

## Turn off

Untick "Show the rating on the front page", or remove the line from `extensions.php`.

## Credit

The rating images and level wording are from rpgrating.com, licensed
[CC BY-NC-SA 4.0](http://creativecommons.org/licenses/by-nc-sa/4.0/):
keep the credit, and don't use them commercially.
