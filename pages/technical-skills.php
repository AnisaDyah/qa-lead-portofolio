<?php
/*
 * Page 6 — Technical Skills
 * Content: /data/technical-skills.json
 * Styling follows the QA Management page design language.
 */
$technicalData = load_json('technical-skills.json');
$technicalGroups = $technicalData['technical_groups'] ?? [];
$platforms = $technicalData['platforms'] ?? [];
$logoColors = $technicalData['logo_colors'] ?? [];

function technical_logo_url(string $slug, array $logoColors): string
{
    $color = $logoColors[$slug] ?? '3659D9';
    return 'https://cdn.simpleicons.org/' . rawurlencode($slug) . '/' . rawurlencode($color);
}
?>
<link rel="stylesheet" href="assets/css/technical-skills.css">
<section class="tech-hero" aria-labelledby="technical-skills-title">
    <!-- <div class="tech-hero-index">
        <span class="tech-eyebrow">PORTFOLIO / WORKSPACE</span>
        <strong>06</strong>
    </div> -->
    <div class="tech-hero-title">
        <p class="eyebrow">WORKSPACE / TECHNICAL</p>
        <h1 id="technical-skills-title">Technical <span>Skills.</span></h1>
    </div>
    <p class="tech-hero-description">
        Practical technical capabilities, tools, and technologies I use to support
        software quality, reliability, and integration across enterprise financial, ERP, and middleware ecosystems.
    </p>
</section>

    <section class="tech-skill-list" aria-label="Technical skill categories">
        <?php foreach ($technicalGroups as $index => $group): ?>
            <article class="tech-skill-row">
                <div class="tech-row-heading">
                    <span class="tech-row-number"><?= sprintf('%02d', $index + 1) ?></span>
                    <span class="tech-row-icon" aria-hidden="true">
                        <?php if (($group['icon'] ?? '') === 'clipboard'): ?>
                            <svg viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="18" rx="2"/><path d="M9 4V2h6v2M8 10l1.5 1.5L12 9M14 11h2M8 16l1.5 1.5L12 15M14 17h2"/></svg>
                        <?php elseif (in_array(($group['icon'] ?? ''), ['code','brackets'], true)): ?>
                            <svg viewBox="0 0 24 24"><path d="m8 6-6 6 6 6M16 6l6 6-6 6M14 3l-4 18"/></svg>
                        <?php elseif (($group['icon'] ?? '') === 'api'): ?>
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 15 8-8M8 8l2-2M14 18l2-2"/></svg>
                        <?php elseif (($group['icon'] ?? '') === 'gauge'): ?>
                            <svg viewBox="0 0 24 24"><path d="M3 17a9 9 0 1 1 18 0M6 17h12M12 12l5-5"/><circle cx="12" cy="12" r="1"/></svg>
                        <?php elseif (($group['icon'] ?? '') === 'gear'): ?>
                            <svg viewBox="0 0 24 24"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>
                        <?php else: ?>
                            <svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></svg>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="tech-row-copy">
                    <h2><?= e($group['title'] ?? '') ?></h2>
                    <p><?= e($group['description'] ?? '') ?></p>
                </div>
                <div class="tech-row-tools">
                    <?php foreach (($group['tags'] ?? []) as $tag): ?>
                        <span class="tech-tool-chip">
                            <span class="tech-tool-icon" data-logo="<?= e($tag['logo'] ?? '') ?>" aria-hidden="true">
                                <?php if (!empty($tag['logo']) || !empty($tag['logo_url'])): ?>
                                    <img src="<?= e($tag['logo_url'] ?? technical_logo_url($tag['logo'], $logoColors)) ?>" alt="" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                                <?php endif; ?>
                                <span class="tech-tool-fallback" <?= (!empty($tag['logo']) || !empty($tag['logo_url'])) ? 'hidden' : '' ?>><?php if (!empty($tag['icon'])): ?><i data-lucide="<?= e($tag['icon']) ?>"></i><?php else: ?><?= e($tag['mark'] ?? '•') ?><?php endif; ?></span>
                            </span>
                            <?php if (trim((string)($tag['label'] ?? '')) !== ''): ?><span><?= e($tag['label']) ?></span><?php else: ?><span class="visually-hidden">Oracle Database</span><?php endif; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="tech-platforms" aria-labelledby="tech-platforms-title">
        <div class="tech-section-heading">
            <div>
                <div class="eyebrow">SYSTEMS &amp; ENVIRONMENTS</div>
                <h2 id="tech-platforms-title">Platform Experience</h2>
            </div>
            <p>Enterprise platforms and business systems encountered across project delivery.</p>
        </div>
        <div class="tech-platform-grid">
            <?php foreach ($platforms as $platform): ?>
                <article class="tech-platform-card<?= ($platform['layout'] ?? '') === 'stacked' ? ' tech-platform-card-stacked' : '' ?>">
                    <span class="tech-platform-icon" data-logo="<?= e($platform['logo'] ?? '') ?>" aria-hidden="true">
                        <?php if (!empty($platform['logo']) || !empty($platform['logo_url'])): ?>
                            <img src="<?= e($platform['logo_url'] ?? technical_logo_url($platform['logo'], $logoColors)) ?>" alt="" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                        <?php endif; ?>
                        <span <?= (!empty($platform['logo']) || !empty($platform['logo_url'])) ? 'hidden' : '' ?>><?php if (!empty($platform['icon'])): ?><i data-lucide="<?= e($platform['icon']) ?>"></i><?php else: ?><?= e($platform['mark'] ?? '•') ?><?php endif; ?></span>
                    </span>
                    <div><?php if (trim((string)($platform['name'] ?? '')) !== ''): ?><h3><?= e($platform['name']) ?></h3><?php endif; ?><?php if (trim((string)($platform['detail'] ?? '')) !== ''): ?><p><?= e($platform['detail']) ?></p><?php endif; ?></div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

