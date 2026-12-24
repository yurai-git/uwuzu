# Card

The card component is a container that can be used to group related content.

## Usage

Cards are created using the `start()` and `end()` methods.

### Colors

There are two colors of the component: `Filled` and `Outlined` (default). Use
the `color` parameter to specify the color.

```php
<?php Card::start(
    color: Card\Color::Filled,
); ?>
    Hello, world!
<?php Card::end(); ?>
```

### Bypass sanitization

Use the `bypassSanitization` parameter to bypass HTML sanitization of the inner
content. Do not pass user-generated content with this parameter enabled.

```php
<?php Card::start(
    bypassSanitization: true
); ?>
    <?php Button::create(
        label: 'Button',
    ); ?>
<?php Card::end(); ?>
```

## Accessibility

### Accessible name

If the accessible name is missing or inaccurate, add one using the `ariaLabel`
parameter.

## API

### `start()`

| Name                 | Type                             | Default           | Description                                                        |
| -------------------- | -------------------------------- | ----------------- | ------------------------------------------------------------------ |
| `ariaLabel`          | `string \| null`                 | `null`            | Adds an accessible name. Equivalent to the `aria-label` attribute. |
| `bypassSanitization` | `boolean`                        | `false`           | Bypasses HTML sanitization of the inner content.                   |
| `color`              | `Color ('Filled' \| 'Outlined')` | `Color::Outlined` | Defines the color of the component.                                |
| `semanticName`       | `string`                         | `'uwuzu-card'`    | Defines the semantic name of the component.                        |
