<?php
$path=__DIR__.'/../data/projects.json'; $projects=json_decode(file_get_contents($path),true) ?: [];
function pde($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$id=(string)($_GET['id']??'');$project=null;foreach($projects as $item){if($item['id']===$id && (int)($item['status'] ?? 1)===1){$project=$item;break;}}
if(!$project){http_response_code(404);?><section class="project-detail"><a href="index.php?page=projects">← Back to Projects</a><h1>Project not found</h1></section><?php return;}
$caseStudy = is_array($project['caseStudy'] ?? null) ? $project['caseStudy'] : [];
$caseScope = is_array($caseStudy['scope'] ?? null) ? $caseStudy['scope'] : ($project['scope'] ?? []);
?>
<link rel="stylesheet" href="assets/css/project-detail.css">
<section class="project-detail"><a class="back" href="index.php?page=projects">← Back to Projects</a>
<header class="detail-hero"><div><p class="eyebrow">PROJECT CASE STUDY · <?=pde($project['roleTitle'] ?? $project['roleCategory'])?></p><h1><?=pde($project['title'])?></h1></div><dl><?php foreach(['Role'=>'roleCategory','Company'=>'company','Period'=>'period','Category'=>'category'] as $label=>$key):if($project[$key]):?><div><dt><?=pde($label)?></dt><dd><?=pde($key === 'roleCategory' ? ($project['roleTitle'] ?? $project[$key]) : $project[$key])?></dd></div><?php endif;endforeach;?><?php if (!empty($project['projectTypeDetail'])): ?><div><dt>Project Type</dt><dd><?=pde($project['projectTypeDetail'])?></dd></div><?php endif; ?></dl></header>
<?php if(($caseStudy['overview'] ?? $project['summary'] ?? '') || $caseScope || !empty($caseStudy['businessContext'])):?>
<section class="detail-section two">
    <div>
        <small>OVERVIEW</small><h2>Project Overview</h2>
        <p><?=pde($caseStudy['overview'] ?? $project['summary'] ?? '')?></p>
        <?php if (!empty($caseStudy['businessContext'])): ?><p class="project-business-context"><?=pde($caseStudy['businessContext'])?></p><?php endif; ?>
    </div>
    <?php if($caseScope):?><div><small>SCOPE</small><h2>Project Scope</h2><ul><?php foreach($caseScope as $v):?><li><?=pde($v)?></li><?php endforeach;?></ul></div><?php endif;?>
</section>
<?php endif;?>
<?php
$projectMetricLabels = [
    'projectProgress' => 'Project Progress',
    'tasksCompleted' => 'Tasks Completed',
    'tasksDone' => 'Tasks Done',
    'tasksClosed' => 'Tasks Closed',
    'totalModules' => 'Total Modules',
];
$projectMetrics = is_array($project['metrics'] ?? null) ? $project['metrics'] : [];
?>
<?php if ($projectMetrics): ?>
<section class="detail-section project-metrics-section">
    <small>DELIVERY SNAPSHOT</small><h2>Project Metrics</h2>
    <div class="project-metrics-grid">
        <?php foreach ($projectMetricLabels as $metricKey => $metricLabel):
            if (!array_key_exists($metricKey, $projectMetrics)) continue;
            $metricData = $projectMetrics[$metricKey];
            $metricValue = is_array($metricData) ? ($metricData['value'] ?? null) : $metricData;
            if ($metricValue === null || $metricValue === '') continue;
            $metricUnit = is_array($metricData) ? trim((string)($metricData['unit'] ?? '')) : '';
            $metricValueText = (string)$metricValue . ($metricUnit === '%' ? '%' : ($metricUnit !== '' ? ' ' . $metricUnit : ''));
            $metricNote = is_array($metricData) && !empty($metricData['isEstimate'])
                ? 'Estimate' . (!empty($metricData['description']) ? ' · ' . $metricData['description'] : '')
                : '';
        ?>
        <article class="project-stat-card"><strong><?=pde($metricValueText)?></strong><span><?=pde($metricLabel)?></span><?php if ($metricNote !== ''): ?><small><?=pde($metricNote)?></small><?php endif; ?></article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php if (!empty($project['businessFlows']) && is_array($project['businessFlows'])): ?>
<section class="detail-section business-flows-section">
    <small>CORE BUSINESS FLOWS</small><h2>Application Modules</h2>
    <div class="business-flows-grid">
        <?php foreach ($project['businessFlows'] as $flow): if (!is_array($flow)) continue; ?>
        <article class="business-flow-card">
            <h3><?=pde($flow['name'] ?? 'Business Flow')?></h3>
            <?php if (!empty($flow['description'])): ?><p><?=pde($flow['description'])?></p><?php endif; ?>
            <?php if (!empty($flow['moduleHighlights']) && is_array($flow['moduleHighlights'])): ?>
            <ul><?php foreach ($flow['moduleHighlights'] as $highlight): ?><li><?=pde($highlight)?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<!-- <?php if($project['metricsQa']):?><section class="detail-section"><small>QUALITY & EXECUTION</small><h2>QA Metrics</h2><div class="metric-grid"><?php foreach($project['metricsQa'] as $v):?><div><?=pde($v)?></div><?php endforeach;?></div></section><?php endif;?> -->

<?php
$roleType = strtolower(trim((string)($project['roleCategory'] ?? '')));
$detailText = static function ($value, string $fallback): string {
    if (is_array($value)) {
        $value = implode(' · ', array_filter(array_map('trim', array_map('strval', $value))));
    }
    $value = trim((string)$value);
    return $value !== '' ? $value : $fallback;
};
$detailCards = [];
$detailEyebrow = 'QUALITY & EXECUTION';
$detailHeading = 'QA Metrics';

if ($roleType === 'developer') {
    $detailEyebrow = 'DEVELOPMENT';
    $detailHeading = 'Development Delivery';
    $scopeText = $detailText($project['scope'] ?? [], (string)($project['summary'] ?? ''));
    $developmentDelivery = is_array($project['developmentDelivery'] ?? null) ? $project['developmentDelivery'] : [];
    $tasksDelivered = is_array($developmentDelivery['tasksDelivered'] ?? null) ? $developmentDelivery['tasksDelivered'] : [];
    $gitCommits = is_array($developmentDelivery['gitCommits'] ?? null) ? $developmentDelivery['gitCommits'] : [];
    $featuresBuilt = is_array($developmentDelivery['featuresBuilt'] ?? null) ? $developmentDelivery['featuresBuilt'] : [];
    $deliveryValue = static function (array $entry): string {
        if (!array_key_exists('value', $entry) || $entry['value'] === null || $entry['value'] === '') return '';
        $unit = trim((string)($entry['unit'] ?? ''));
        return (string)$entry['value'] . ($unit === '%' ? '%' : ($unit !== '' ? ' ' . $unit : ''));
    };
    $gitMeta = array_filter([
        !empty($gitCommits['repository']) ? 'Repository: ' . $gitCommits['repository'] : '',
        isset($gitCommits['totalRepositoryCommits']) ? $gitCommits['totalRepositoryCommits'] . ' total repository commits' : '',
        isset($gitCommits['totalContributors']) ? $gitCommits['totalContributors'] . ' contributors' : '',
        !empty($gitCommits['isEstimate']) ? 'Estimate' : '',
    ]);
    $detailCards = [
        [
            'label' => $tasksDelivered['title'] ?? 'Tasks Delivered',
            'value' => $deliveryValue($tasksDelivered),
            'description' => $detailText($tasksDelivered['description'] ?? '', $scopeText ?: 'Task details are not documented for this project.'),
            'items' => is_array($tasksDelivered['items'] ?? null) ? $tasksDelivered['items'] : [],
        ],
        [
            'label' => $gitCommits['title'] ?? 'Git Commits',
            'value' => $deliveryValue($gitCommits),
            'description' => $detailText($gitCommits['description'] ?? $project['gitCommits'] ?? $project['git_commits'] ?? $project['commits'] ?? '', 'Commit history is not documented for this project.'),
            'meta' => implode(' · ', $gitMeta),
        ],
        [
            'label' => $featuresBuilt['title'] ?? 'Features Built',
            'value' => $deliveryValue($featuresBuilt),
            'description' => $detailText($featuresBuilt['description'] ?? '', $detailText($project['featuresBuilt'] ?? $project['features_built'] ?? '', (string)($project['summary'] ?? 'Feature details are not documented for this project.'))),
            'items' => is_array($featuresBuilt['items'] ?? null) ? $featuresBuilt['items'] : [],
        ]
    ];
} elseif ($roleType === 'system analyst') {
    $detailEyebrow = 'SYSTEM ANALYSIS';
    $detailHeading = 'Analysis Delivery';
    $detailCards = [
        ['label' => 'Tasks Delivered', 'description' => $detailText($project['analysisTasks'] ?? $project['analysis_tasks'] ?? $project['scope'] ?? [], (string)($project['summary'] ?? 'Task details are not documented for this project.'))],
        ['label' => 'Business Flow', 'description' => $detailText($project['businessFlow'] ?? $project['business_flow'] ?? (($project['workflow'] ?? '') !== '' ? $project['workflow'] : ($project['scope'] ?? [])), 'Business flow details are not documented for this project.')],
        ['label' => 'Delivery Documents', 'description' => $detailText($project['deliveryDocuments'] ?? $project['delivery_documents'] ?? $project['documents'] ?? $project['deliverables'] ?? [], 'Delivery documents are not documented for this project.')]
    ];
} else {
    $metricCards = [];
    foreach (($project['metricsQa'] ?? []) as $metric) {
        if (preg_match('/^([^:]+):\s*(.*)$/', (string)$metric, $match)) {
            $metricCards[] = ['label' => trim($match[1]), 'description' => trim($match[2])];
        }
    }

    // Split the documented Temenos execution result into its four figures.
    if (count($metricCards) >= 2 && stripos($metricCards[1]['label'], 'pass rate') !== false) {
        preg_match('/approximately\s*([\d,]+)/i', $metricCards[0]['description'], $total);
        preg_match('/(\d+)%.*?(\d+)%.*?(\d+)%/i', $metricCards[1]['description'], $rates);
        if (!empty($total[1]) && !empty($rates[1]) && !empty($rates[2]) && !empty($rates[3])) {
            $metricCards = [
                ['value' => '~' . $total[1], 'label' => 'Total Test Cases', 'description' => 'Test scenarios managed'],
                ['value' => $rates[1] . '%', 'label' => 'Pass Rate', 'description' => 'Test cases passed'],
                ['value' => $rates[2] . '%', 'label' => 'Fail Rate', 'description' => 'Test cases failed'],
                ['value' => $rates[3] . '%', 'label' => 'Others', 'description' => 'Not classified / N/A']
            ];
        }
    }
    $detailCards = $metricCards;
}
?>
<?php if ($detailCards): ?>
<section class="detail-section qa-metrics-section <?= $roleType !== 'quality assurance' ? 'role-delivery-section' : '' ?>">
    <small><?= pde($detailEyebrow) ?></small>
    <h2><?= pde($detailHeading) ?></h2>
    <div class="qa-metrics-grid">
        <?php foreach ($detailCards as $index => $metric): ?>
        <article class="qa-metric-card">
            <?php
            $iconLabel = strtolower((string)($metric['label'] ?? ''));
            $metricIcon = str_contains($iconLabel, 'feature') ? '✦' : (str_contains($iconLabel, 'commit') ? '⑂' : (str_contains($iconLabel, 'task') ? '✓' : ['▱', '✓', '×', '⚙'][$index % 4]));
            ?>
            <div class="qa-metric-icon"><?= pde($metricIcon) ?></div>
            <div class="qa-metric-content">
                <?php if (isset($metric['value']) && $metric['value'] !== ''): ?><h2><?= pde($metric['value']) ?></h2><?php endif; ?>
                <h3><?= pde($metric['label']) ?></h3>
                <?php if ($roleType !== 'developer'): ?><p><?= pde($metric['description']) ?></p><?php endif; ?>
                <?php if (!empty($metric['meta'])): ?><small class="qa-metric-meta"><?= pde($metric['meta']) ?></small><?php endif; ?>
                <?php if (!empty($metric['items'])): ?>
                    <ul class="qa-metric-items">
                        <?php foreach ($metric['items'] as $item): ?>
                            <?php if (is_array($item)): ?>
                                <li><strong><?=pde($item['name'] ?? $item['label'] ?? '')?></strong><?php if (!empty($item['detail'])): ?><span><?=pde($item['detail'])?></span><?php endif; ?></li>
                            <?php else: ?>
                                <li><?=pde($item)?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php
$workflowSteps = [];

if (!empty($project['workflow'])) {
    $workflowSteps = preg_split('/\s*→\s*/u', trim($project['workflow']));
    $workflowSteps = array_values(array_filter(
        array_map('trim', $workflowSteps),
        fn($step) => $step !== ''
    ));
}
?>

<?php if (!empty($workflowSteps)): ?>
<section class="detail-section workflow-section">
    <small>PROCESS</small>
    <h2>Workflow</h2>

    <div class="workflow-grid">
        <?php foreach ($workflowSteps as $index => $step): ?>
            <article class="workflow-card">
                <div class="workflow-card-top">
                    <span class="workflow-number">
                        <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                    </span>
                    <span class="workflow-line"></span>
                </div>

                <p><?= pde($step) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>



<?php
$documentationImages = is_array($project['documentationImages'] ?? null)
    ? $project['documentationImages']
    : [];
?>
<section class="detail-section documentation-section">
    <small>PROJECT EVIDENCE</small>
    <h2>Project Documentation</h2>

    <?php if ($documentationImages): ?>
    <div class="documentation-gallery">
        <?php foreach ($documentationImages as $index => $image): ?>
            <?php if (!empty($image['src'])): ?>
            <button type="button" class="documentation-image" data-gallery-index="<?= $index ?>" aria-label="View <?= pde($image['caption'] ?? 'project screenshot') ?>">
                <img src="<?= pde($image['src']) ?>" alt="<?= pde($image['caption'] ?? 'Project documentation') ?>" loading="lazy">
                <span class="image-view-icon">↗</span>
                <?php if (!empty($image['caption'])): ?><span class="image-caption"><?= pde($image['caption']) ?></span><?php endif; ?>
            </button>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p class="project-documentation-empty">Documentation samples have not been added for this project.</p>
    <?php endif; ?>
</section>




<div class="gallery-lightbox" id="galleryLightbox" aria-hidden="true">
    <button class="gallery-close" type="button" aria-label="Close">×</button>
    <button class="gallery-prev" type="button" aria-label="Previous image">‹</button>

    <div class="gallery-viewer">
        <img id="lightboxImage" src="" alt="">
        <p id="lightboxCaption"></p>
    </div>

    <button class="gallery-next" type="button" aria-label="Next image">›</button>
</div>

<script src="assets/js/project-gallery.js"></script>

<?php
$projectResources = [
    'Tools' => is_array($project['tools'] ?? null) ? $project['tools'] : [],
    'Skills' => is_array($project['skills'] ?? null) ? $project['skills'] : [],
    'Deliverables' => is_array($project['deliverables'] ?? null) ? $project['deliverables'] : [],
];
?>
<section class="detail-section project-resources-section">
    <small>PROJECT RESOURCES</small>
    <h2>Tools, Skills &amp; Deliverables</h2>
    <div class="project-resources-grid">
        <?php foreach ($projectResources as $label => $items): ?>
        <article class="project-resource-card">
            <h3><?= pde($label) ?></h3>
            <?php if ($items): ?>
                <div class="chips">
                    <?php foreach ($items as $item): ?>
                        <?php if (is_array($item) && !empty($item['url']) && !empty($item['label'])): ?>
                            <a class="project-resource-link" href="<?= pde($item['url']) ?>" target="_blank" rel="noopener noreferrer"><?= pde($item['label']) ?> ↗</a>
                        <?php else: ?>
                            <span><?= pde(is_array($item) ? ($item['label'] ?? '') : $item) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="project-resource-empty">Not documented for this project.</p>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<footer><a href="index.php?page=projects">← Back to all projects</a></footer></section>
