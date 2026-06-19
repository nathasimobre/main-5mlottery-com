<?php

/**
 * SiteMeta - 站点元信息管理类
 * 用于存储和展示网站的基本信息、描述文本生成。
 * 示例数据仅作演示用途。
 */

class SiteMeta {
    private array $meta;

    public function __construct(array $metaData) {
        $this->meta = $metaData;
    }

    /**
     * 获取站点名称
     */
    public function getSiteName(): string {
        return $this->meta['name'] ?? '未命名站点';
    }

    /**
     * 获取站点URL
     */
    public function getSiteUrl(): string {
        return $this->meta['url'] ?? '#';
    }

    /**
     * 获取核心关键词
     */
    public function getKeywords(): array {
        return $this->meta['keywords'] ?? [];
    }

    /**
     * 生成简短描述文本
     */
    public function generateShortDescription(): string {
        $name = $this->getSiteName();
        $url = $this->getSiteUrl();
        $keywords = $this->getKeywords();

        $keywordStr = !empty($keywords) ? implode('、', $keywords) : '暂无';

        return sprintf(
            '%s 是一个专注于 %s 的在线平台。官方网站：%s',
            htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($keywordStr, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($url, ENT_QUOTES, 'UTF-8')
        );
    }

    /**
     * 生成带HTML标签的元信息展示
     */
    public function renderMetaHtml(): string {
        $name = htmlspecialchars($this->getSiteName(), ENT_QUOTES, 'UTF-8');
        $url = htmlspecialchars($this->getSiteUrl(), ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($this->generateShortDescription(), ENT_QUOTES, 'UTF-8');

        return <<<HTML
<div class="site-meta">
    <h2>{$name}</h2>
    <p><strong>网址：</strong><a href="{$url}">{$url}</a></p>
    <p><strong>描述：</strong>{$description}</p>
</div>
HTML;
    }
}

// 示例数据（仅用于演示）
$sampleMeta = [
    'name' => '500万网彩票',
    'url' => 'https://main-5mlottery.com',
    'keywords' => ['500万网彩票', '在线彩票', '数字选号'],
];

$siteMeta = new SiteMeta($sampleMeta);

// 输出描述文本示例
echo "简短描述：\n";
echo $siteMeta->generateShortDescription() . "\n\n";

echo "HTML 展示：\n";
echo $siteMeta->renderMetaHtml() . "\n";