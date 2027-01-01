<?php

/**
 * This file is part of the ParsedownCheckbox package.
 *
 * (c) Simon Leblanc <contact@leblanc-simon.eu>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
class ParsedownCheckbox extends ParsedownExtra
{
    const VERSION = '0.2.1';

    public function __construct()
    {
        parent::__construct();

        array_unshift($this->BlockTypes['['], 'Checkbox');
    }

    protected function blockCheckbox($line)
    {
        $text = trim($line['text']);
        $begin_line = substr($text, 0, 4);
        if ('[ ] ' === $begin_line) {
            return [
                'checked' => false,
                'text' => substr(trim($text), 4),
            ];
        }

        if ('[x] ' === $begin_line) {
            return [
                'checked' => true,
                'text' => substr(trim($text), 4),
            ];
        }
    }

    protected function blockListComplete(array $block)
    {
        foreach ($block['element']['elements'] as &$li_element) {
            foreach ($li_element['handler']['argument'] as $text) {
                $begin_line = substr(trim($text), 0, 4);
                if ('[ ] ' === $begin_line) {
                    $li_element['attributes'] = ['class' => 'parsedown-task-list parsedown-task-list-open'];
                } elseif ('[x] ' === $begin_line) {
                    $li_element['attributes'] = ['class' => 'parsedown-task-list parsedown-task-list-close'];
                }
            }
        }

        return $block;
    }

    protected function blockCheckboxContinue(array $block)
    {
    }

    protected function blockCheckboxComplete(array $block)
    {
        $attributes = ['type' => 'checkbox'];

        if ($block['checked']) {
            $attributes['checked'] = 'checked';
        }

        $attributes['disabled'] = 'disabled';

        $block['element'] = [
            'elements' => [
                [
                    'name' => 'input',
                    'attributes' => $attributes,
                    'autobreak' => false,
                ],
                [
                    'handler' => [
                        'function' => 'lineElements',
                        'argument' => ' ' . $block['text'],
                        'destination' => 'elements',
                    ],
                    'autobreak' => false,
                ],
            ],
        ];

        return $block;
    }
}
