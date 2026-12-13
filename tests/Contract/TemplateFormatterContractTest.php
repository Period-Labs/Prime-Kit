<?php

declare(strict_types=1);

namespace Period\PrimeKit\Tests\Contract;

use PHPUnit\Framework\TestCase;
use Period\PrimeKit\TemplateFormatter;

/** R4: plain-text substitution only; no escaping, no re-expansion; scalar casting and placeholder charset. */
final class TemplateFormatterContractTest extends TestCase
{
    private function format(string $template, array $context = []): string
    {
        return (new TemplateFormatter())->format($template, $context);
    }

    public function testOutputIsNotHtmlEscaped(): void
    {
        $this->assertSame(
            '<p><script>alert("x")</script> & \'q\'</p>',
            $this->format('<p>{{ v }}</p>', ['v' => '<script>alert("x")</script> & \'q\''])
        );
    }

    public function testSubstitutedValuesAreNotReExpanded(): void
    {
        $this->assertSame('{{ b }}', $this->format('{{ a }}', ['a' => '{{ b }}', 'b' => 'X']));
    }

    public function testReplacementBackreferenceSyntaxIsLiteral(): void
    {
        $this->assertSame('$1 \\1 ${0}', $this->format('{{ a }}', ['a' => '$1 \\1 ${0}']));
    }

    public function testScalarCasting(): void
    {
        $this->assertSame('[1][][0][1.5][-0]', $this->format('[{{ t }}][{{ f }}][{{ z }}][{{ d }}][{{ s }}]', [
            't' => true, 'f' => false, 'z' => 0, 'd' => 1.5, 's' => '-0',
        ]));
    }

    public function testStringableObjectBecomesEmpty(): void
    {
        $stringable = new class () {
            public function __toString(): string
            {
                return 'S';
            }
        };

        $this->assertSame('[]', $this->format('[{{ o }}]', ['o' => $stringable]));
    }

    public function testDotsAreLiteralKeyCharactersNotPaths(): void
    {
        $this->assertSame('[lit][]', $this->format('[{{ a.b }}][{{ c.d }}]', ['a.b' => 'lit', 'c' => ['d' => 'nested']]));
    }

    public function testIntegerKeysAreAddressable(): void
    {
        $this->assertSame('zero', $this->format('{{ 0 }}', ['zero']));
    }

    public function testPlaceholdersOutsideAsciiWordCharsetAreLeftVerbatim(): void
    {
        $this->assertSame('{{ 名前 }}|{{ a-b }}|{{ }}', $this->format('{{ 名前 }}|{{ a-b }}|{{ }}', ['名前' => 'x', 'a-b' => 'y']));
    }

    public function testMultibyteValuesAreSubstitutedUnchanged(): void
    {
        $this->assertSame('名前: 太郎', $this->format('名前: {{ name }}', ['name' => '太郎']));
    }

    public function testOnlyOuterWhitespaceIsTrimmed(): void
    {
        $this->assertSame("a\n  b", $this->format("\n {{ x }}\n  {{ y }} \t", ['x' => 'a', 'y' => 'b']));
    }

    public function testClassIsIntentionallyExtensible(): void
    {
        $this->assertFalse((new \ReflectionClass(TemplateFormatter::class))->isFinal());
    }
}
