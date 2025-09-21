<?php

use PHPUnit\Framework\TestCase;

class WordReverserTest extends TestCase
{
    public function testSingleWord()
    {
        $this->assertEquals('olleH', WordReverser::reverseWords('Hello'));
    }

    public function testMultipleWords()
    {
        $this->assertEquals('olleH dlroW', WordReverser::reverseWords('Hello World'));
    }

    public function testPreserveCase()
    {
        $this->assertEquals('Olleh', WordReverser::reverseWords('Hello'));
        $this->assertEquals('tseT', WordReverser::reverseWords('Test'));
    }

    public function testWordsWithApostrophes()
    {
        $this->assertEquals("s'teL", WordReverser::reverseWords("Let's"));
        $this->assertEquals("o'No", WordReverser::reverseWords("O'no"));
    }

    public function testWhitespacePreservation()
    {
        $this->assertEquals(" olleH  dlroW ", WordReverser::reverseWords(" Hello  World "));
    }

    public function testNonLetterCharacters()
    {
        $this->assertEquals("!dlroW ,olleH", WordReverser::reverseWords("!World ,Hello"));
    }
}
