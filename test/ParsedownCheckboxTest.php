<?php

class ParsedownCheckboxTest extends PHPUnit_Framework_TestCase
{
    const MARKDOWN = <<<EOF
Test

- [ ] test 1
- [] test 2
- [x] test 3
    - [ ] test 4 <a></a>
    - [x] test 5
- [test](https://markdown.org) 6
- [x](https://markdown.org) test 7
- [x] [test 8](https://markdown.org)
- [ ] **test 9**
EOF;

    const HTML = <<<EOF
<p>Test</p>
<ul>
<li class="parsedown-task-list parsedown-task-list-open"><input type="checkbox" disabled="disabled" /> test 1</li>
<li>[] test 2</li>
<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> test 3<ul>
<li class="parsedown-task-list parsedown-task-list-open"><input type="checkbox" disabled="disabled" /> test 4 <a></a></li>
<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> test 5</li>
</ul>
</li>
<li><a href="https://markdown.org">test</a> 6</li>
<li><a href="https://markdown.org">x</a> test 7</li>
<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> <a href="https://markdown.org">test 8</a></li>
<li class="parsedown-task-list parsedown-task-list-open"><input type="checkbox" disabled="disabled" /> <strong>test 9</strong></li>
</ul>
EOF;

    const HTML_SANITIZED = <<<EOF
<p>Test</p>
<ul>
<li class="parsedown-task-list parsedown-task-list-open"><input type="checkbox" disabled="disabled" /> test 1</li>
<li>[] test 2</li>
<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> test 3<ul>
<li class="parsedown-task-list parsedown-task-list-open"><input type="checkbox" disabled="disabled" /> test 4 &lt;a&gt;&lt;/a&gt;</li>
<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> test 5</li>
</ul>
</li>
<li><a href="https://markdown.org">test</a> 6</li>
<li><a href="https://markdown.org">x</a> test 7</li>
<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> <a href="https://markdown.org">test 8</a></li>
<li class="parsedown-task-list parsedown-task-list-open"><input type="checkbox" disabled="disabled" /> <strong>test 9</strong></li>
</ul>
EOF;

    public function testCheckbox()
    {
        $parsedown = new ParsedownCheckbox();
        $this->assertEquals(self::HTML, $parsedown->text(self::MARKDOWN));
    }

    public function testCheckboxWithSafeMode()
    {
        $parsedown = new ParsedownCheckbox();
        $parsedown->setSafeMode(true);
        $this->assertEquals(self::HTML_SANITIZED, $parsedown->text(self::MARKDOWN));
    }

    public function testCheckboxWithMarkupEscaped()
    {
        $parsedown = new ParsedownCheckbox();
        $parsedown->setMarkupEscaped(true);
        $this->assertEquals(self::HTML_SANITIZED, $parsedown->text(self::MARKDOWN));
    }

    /**
     * @dataProvider provideUnsafeUrls
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideUnsafeUrls')]
    public function testUnsafeUrlsAreNeutralizedInSafeMode($markdown, $expected)
    {
        $parsedown = new ParsedownCheckbox();
        $parsedown->setSafeMode(true);
        $this->assertEquals($expected, $parsedown->text($markdown));
    }

    public static function provideUnsafeUrls()
    {
        return [
            'link in checked checkbox' => [
                '[x] [XSS](javascript:alert(1))',
                '<input type="checkbox" checked="checked" disabled="disabled" /> <a href="javascript%3Aalert(1)">XSS</a>',
            ],
            'link in unchecked checkbox' => [
                '[ ] [XSS](javascript:alert(1))',
                '<input type="checkbox" disabled="disabled" /> <a href="javascript%3Aalert(1)">XSS</a>',
            ],
            'image' => [
                '[ ] ![XSS](javascript:alert(1))',
                '<input type="checkbox" disabled="disabled" /> <img src="javascript%3Aalert(1)" alt="XSS" />',
            ],
            'link in list item' => [
                '- [x] [XSS](javascript:alert(1))',
                "<ul>\n".'<li class="parsedown-task-list parsedown-task-list-close"><input type="checkbox" checked="checked" disabled="disabled" /> <a href="javascript%3Aalert(1)">XSS</a></li>'."\n</ul>",
            ],
        ];
    }

    public function testCodeIsNotDoubleEscaped()
    {
        $expected = '<input type="checkbox" checked="checked" disabled="disabled" /> <code>&lt;b&gt;</code>';

        $parsedown = new ParsedownCheckbox();
        $parsedown->setSafeMode(true);
        $this->assertEquals($expected, $parsedown->text('[x] `<b>`'));

        $parsedown = new ParsedownCheckbox();
        $parsedown->setMarkupEscaped(true);
        $this->assertEquals($expected, $parsedown->text('[x] `<b>`'));
    }
}
