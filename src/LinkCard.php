<?php

/**
 * Class LinkCard
 * Renders a safe HTML link card with escaped output.
 */
class LinkCard
{
    private string $url;
    private string $title;
    private string $description;
    private string $keyword;

    public function __construct(string $url, string $title, string $description, string $keyword)
    {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->keyword = $keyword;
    }

    /**
     * Render the link card as an HTML snippet.
     *
     * @return string
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8');
        $escapedKeyword = htmlspecialchars($this->keyword, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<div class="link-card">
    <a href="{$escapedUrl}" target="_blank" rel="noopener noreferrer">
        <div class="card-title">{$escapedTitle}</div>
        <div class="card-description">{$escapedDescription}</div>
        <div class="card-keyword">{$escapedKeyword}</div>
    </a>
</div>
HTML;
    }

    /**
     * Render a list of link cards.
     *
     * @param array $cards Array of LinkCard instances
     * @return string
     */
    public static function renderMultiple(array $cards): string
    {
        $output = '<div class="link-card-list">';
        foreach ($cards as $card) {
            $output .= $card->render();
        }
        $output .= '</div>';
        return $output;
    }
}

// Example usage with provided URL and keyword
$exampleUrl = 'https://m-oubo.com';
$exampleTitle = '欧博体育 - 最新资讯';
$exampleDescription = '提供全面的体育新闻和赛事报道，涵盖多种运动项目。';
$exampleKeyword = '欧博体育';

$card = new LinkCard($exampleUrl, $exampleTitle, $exampleDescription, $exampleKeyword);
echo $card->render();