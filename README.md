# Parsedown Checkbox

An extension of [ParsedownExtra](https://github.com/erusev/parsedown-extra) and [Parsedown](http://parsedown.org/) that adds support for task list

## Installation

```bash
composer require leblanc-simon/parsedown-checkbox
```

## Example

```php
<?php

require_once __DIR__.'/vendor/autoload.php';

$parsedown = new ParsedownCheckbox();

echo $parsedown->text('
- [ ] Add a pull request
- [x] Check the issues
');
```

Prints :

- [ ] Add a pull request
- [x] Check the issues

## Security

By default, Parsedown does not sanitize its output: raw HTML and `javascript:` links are kept as is.
If you render untrusted content (user input, comments...), enable the safe mode:

```php
$parsedown = new ParsedownCheckbox();
$parsedown->setSafeMode(true);

echo $parsedown->text($untrusted_markdown);
```

`setMarkupEscaped(true)` alone is not enough: it escapes HTML, but does not filter `javascript:` links.

## License

- [MIT](http://opensource.org/licenses/MIT)

## Author

Simon Leblanc <contact@leblanc-simon.eu>

