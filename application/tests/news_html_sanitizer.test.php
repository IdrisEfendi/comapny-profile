<?php

namespace Application\Tests;

defined('DS') or exit('No direct script access.');

class NewsHtmlSanitizerTest extends \PHPUnit_Framework_TestCase
{
    public function testAllowsQuillFormattingAndSafeLinks()
    {
        $html = '<h2>Judul</h2><p><strong>tebal</strong> <a href="https://example.com" target="_blank">tautan</a></p><ul><li>item</li></ul>';
        $sanitized = sanitize_news_html($html);

        $this->assertContains('<h2>Judul</h2>', $sanitized);
        $this->assertContains('<strong>tebal</strong>', $sanitized);
        $this->assertContains('href="https://example.com"', $sanitized);
        $this->assertContains('rel="noopener noreferrer"', $sanitized);
        $this->assertContains('<li>item</li>', $sanitized);
    }

    public function testRemovesExecutableMarkupAndUnsafeLinkSchemes()
    {
        $html = '<p onclick="alert(1)">Aman<script>alert(1)</script></p><a href="javascript:alert(1)" onmouseover="alert(1)">tautan</a><img src="x" onerror="alert(1)">';
        $sanitized = sanitize_news_html($html);

        $this->assertNotContains('<script', strtolower($sanitized));
        $this->assertNotContains('onclick', strtolower($sanitized));
        $this->assertNotContains('onmouseover', strtolower($sanitized));
        $this->assertNotContains('onerror', strtolower($sanitized));
        $this->assertNotContains('javascript:', strtolower($sanitized));
        $this->assertNotContains('<img', strtolower($sanitized));
        $this->assertContains('Aman', $sanitized);
    }
}
