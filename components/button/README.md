# Button

The button component can be used as an `<a>` or a `<button>` element.

## Usage

Buttons are created using the `create()` method.

### Colors

There are four colors of the component: `Filled` (default), `Ghost`,
`Outlined`, and `Tonal`. Use the `color` parameter to specify the color.

```php
<?php Button::create(
    color: Button\Color::Filled,
    label: 'Filled',
); ?>
```

### Sizes

There are three sizes of the component: `Large`, `Medium` (default), and
`Small`. Use the `size` parameter to specify the size.

```php
<?php Button::create(
    size: Button\Size::Large,
    label: 'Large',
); ?>
```

### Error display styles

There are three error display styles of the component: `Always`, `Hover`, and
`None` (default). Use the `error` parameter to specify the error display style.

```php
<?php Button::create(
    error: Button\Error::Always,
    label: 'Always',
); ?>
```

### Inner content

Use the `start()` and `end()` methods to include content inside the component.

```php
<?php Button::start(); ?>
    Content
<?php Button::end(); ?>
```

Use the `bypassSanitization` parameter to bypass HTML sanitization of the inner
content. Do not pass user-generated content with this parameter enabled.

```php
<?php Button::start(
    bypassSanitization: true,
    label: 'Open settings',
); ?>
    <?php DialogTrigger::create(
        for: 'settings-dialog',
    ); ?>
<?php Button::end(); ?>
```

## Accessibility

### Hiding from assistive technologies

Icons are hidden from assistive technologies using the `aria-hidden="true"`
attribute.

### Accessible name

If the accessible name is missing or inaccurate, add one using the `ariaLabel`
parameter.

```php
<?php Button::create(
    ariaLabel: 'Compose a new message',
    icon: '/images/add.svg',
); ?>
```

### Focusable and disabled

Use the `softDisabled` parameter to make the button non-interactive, but still
focusable.

```php
<?php Button::create(
    label: 'Soft-disabled',
    softDisabled: true,
); ?>
```

## API

### `create()`

| Name           | Type                                                   | Default          | Description                                                                                                                         |
| -------------- | ------------------------------------------------------ | ---------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `ariaLabel`    | `string \| null`                                       | `null`           | Adds an accessible name. Equivalent to the `aria-label` attribute.                                                                  |
| `color`        | `Color ('Filled' \| 'Ghost' \| 'Outlined' \| 'Tonal')` | `Color::Filled`  | Defines the color of the component.                                                                                                 |
| `disabled`     | `boolean`                                              | `false`          | Indicates whether the user can interact with the component. Equivalent to the `disabled` attribute of the `<button>` element.       |
| `download`     | `boolean`                                              | `false`          | Indicates that the hyperlink is to be used for downloading a resource. Equivalent to the `download` attribute of the `<a>` element. |
| `error`        | `Error ('Always' \| 'Hover' \| 'None')`                | `Error::None`    | Defines the error display style of the component.                                                                                   |
| `href`         | `string \| null`                                       | `null`           | The URL of a linked resource. Equivalent to the `href` attribute of the `<a>` element.                                              |
| `icon`         | `string \| null`                                       | `null`           | Defines the icon to be displayed in the component.                                                                                  |
| `label`        | `string \| null`                                       | `null`           | Defines the text label to be displayed in the component.                                                                            |
| `rel`          | `string \| null`                                       | `null`           | Specifies the relationship of the target object to the link object. Equivalent to the `rel` attribute of the `<a>` element.         |
| `semanticName` | `string`                                               | `'uwuzu-button'` | Defines the semantic name of the component.                                                                                         |
| `size`         | `Size ('Large' \| 'Medium' \| 'Small')`                | `Size::Medium`   | Defines the size of the component.                                                                                                  |
| `softDisabled` | `boolean`                                              | `false`          | Makes the component non-interactive, but still focusable.                                                                           |
| `target`       | `string \| null`                                       | `null`           | Specifies where to open the linked document. Equivalent to the `target` attribute of the `<a>` element.                             |
| `type`         | `string`                                               | `'submit'`       | Defines the default behavior of the component. Equivalent to the `type` attribute of the `<button>` element.                        |

### `start()`

| Name                 | Type                                                   | Default          | Description                                                                                                                         |
| -------------------- | ------------------------------------------------------ | ---------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `ariaLabel`          | `string \| null`                                       | `null`           | Adds an accessible name. Equivalent to the `aria-label` attribute.                                                                  |
| `bypassSanitization` | `boolean`                                              | `false`          | Bypasses HTML sanitization of the inner content.                                                                                    |
| `color`              | `Color ('Filled' \| 'Ghost' \| 'Outlined' \| 'Tonal')` | `Color::Filled`  | Defines the color of the component.                                                                                                 |
| `disabled`           | `boolean`                                              | `false`          | Indicates whether the user can interact with the component. Equivalent to the `disabled` attribute of the `<button>` element.       |
| `download`           | `boolean`                                              | `false`          | Indicates that the hyperlink is to be used for downloading a resource. Equivalent to the `download` attribute of the `<a>` element. |
| `error`              | `Error ('Always' \| 'Hover' \| 'None')`                | `Error::None`    | Defines the error display style of the component.                                                                                   |
| `href`               | `string \| null`                                       | `null`           | The URL of a linked resource. Equivalent to the `href` attribute of the `<a>` element.                                              |
| `icon`               | `string \| null`                                       | `null`           | Defines the icon to be displayed in the component.                                                                                  |
| `label`              | `string \| null`                                       | `null`           | Defines the text label to be displayed in the component.                                                                            |
| `rel`                | `string \| null`                                       | `null`           | Specifies the relationship of the target object to the link object. Equivalent to the `rel` attribute of the `<a>` element.         |
| `semanticName`       | `string`                                               | `'uwuzu-button'` | Defines the semantic name of the component.                                                                                         |
| `size`               | `Size ('Large' \| 'Medium' \| 'Small')`                | `Size::Medium`   | Defines the size of the component.                                                                                                  |
| `softDisabled`       | `boolean`                                              | `false`          | Makes the component non-interactive, but still focusable.                                                                           |
| `target`             | `string \| null`                                       | `null`           | Specifies where to open the linked document. Equivalent to the `target` attribute of the `<a>` element.                             |
| `type`               | `string`                                               | `'submit'`       | Defines the default behavior of the component. Equivalent to the `type` attribute of the `<button>` element.                        |
