<?php
/**
 * Projects listing page.
 * Data source: data/projects.json (exported from Project_List_Revised_v2.xlsx).
 * If the main application already loads $projects, that array is reused.
 */
if (!isset($projects) || !is_array($projects)) {
    $jsonPath = __DIR__ . '/../data/projects.json';
    $decoded = is_file($jsonPath) ? json_decode(file_get_contents($jsonPath), true) : [];
    $projects = is_array($decoded) ? $decoded : [];
}
$projectItems = array_values(array_filter(
    $projects,
    static fn($project) => (int)($project['status'] ?? 1) === 1
));
$projectEndTimestamp = static function (array $project): int {
    $period = trim((string)($project['period'] ?? ''));
    $monthNumbers = [
        'jan' => 1, 'january' => 1,
        'feb' => 2, 'february' => 2,
        'mar' => 3, 'march' => 3,
        'apr' => 4, 'april' => 4,
        'may' => 5, 'mei' => 5,
        'jun' => 6, 'june' => 6,
        'jul' => 7, 'july' => 7,
        'aug' => 8, 'ags' => 8, 'august' => 8,
        'sep' => 9, 'sept' => 9, 'september' => 9,
        'oct' => 10, 'october' => 10,
        'nov' => 11, 'november' => 11,
        'dec' => 12, 'des' => 12, 'december' => 12,
    ];
    preg_match_all('/([a-z]+)\s+(?:(\d{1,2}),?\s+)?(\d{4})/i', $period, $matches, PREG_SET_ORDER);
    if (!$matches) return 0;
    $endDate = end($matches);
    $month = $monthNumbers[strtolower($endDate[1])] ?? 0;
    if ($month === 0) return 0;
    $day = isset($endDate[2]) && $endDate[2] !== '' ? (int)$endDate[2] : (int)date('t', mktime(0, 0, 0, $month, 1, (int)$endDate[3]));
    return mktime(0, 0, 0, $month, $day, (int)$endDate[3]);
};
usort($projectItems, static function (array $left, array $right) use ($projectEndTimestamp): int {
    return $projectEndTimestamp($right) <=> $projectEndTimestamp($left);
});
$totalProjects = count($projectItems);
$projectTypeKey = static fn(string $type): string => strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $type), '-'));
$projectTypes = [];
foreach ($projectItems as $projectItem) {
    $typeLabel = trim((string)($projectItem['projectType'] ?? ''));
    if ($typeLabel === '') continue;
    $typeKey = $projectTypeKey($typeLabel);
    if (!isset($projectTypes[$typeKey])) $projectTypes[$typeKey] = ['label' => $typeLabel, 'count' => 0];
    $projectTypes[$typeKey]['count']++;
}

$categories = [];
foreach ($projectItems as $item) {
    $category = trim((string)($item['roleCategory'] ?? 'Other'));
    $key = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $category));
    if (!isset($categories[$key])) $categories[$key] = ['label' => $category, 'count' => 0];
    $categories[$key]['count']++;
}
$roles = array_values(array_unique(array_filter(array_map(
    fn($item) => trim((string)($item['roleCategory'] ?? '')),
    $projectItems
))));
if (!function_exists('project_page_escape')) {
    function project_page_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
}
?>
<link rel="stylesheet" href="assets/css/projects-page.css">

<section class="projects-page">
    <header class="projects-hero">
        <div class="projects-hero-copy">
            <div class="eyebrow"><span></span> WORKSPACE / PROJECTS</div>
            <h1>Project <span>Experience</span></h1>
            <p>A collection of projects across software development, system analysis, and quality assurance.</p>
        </div>
        <div class="projects-highlights">
            <div class="projects-highlight"><strong><?= number_format($totalProjects) ?>+</strong><span>Total Projects</span></div>
            <div class="projects-highlight"><strong><?= count($roles) ?></strong><span>Professional Roles</span></div>
        </div>
    </header>

    <div class="projects-toolbar">
        <label class="projects-type-filter">
            <span>Role</span>
            <select id="projectRoleFilter" aria-label="Filter projects by role">
                <option value="all">All roles (<?= $totalProjects ?>)</option>
                <?php foreach ($categories as $key => $category): ?>
                    <option value="<?= project_page_escape($key) ?>"><?= project_page_escape($category['label']) ?> (<?= $category['count'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="projects-type-filter">
            <span>Project type</span>
            <select id="projectTypeFilter" aria-label="Filter projects by type">
                <option value="all">All project types</option>
                <?php foreach ($projectTypes as $typeKey => $projectType): ?>
                    <option value="<?= project_page_escape($typeKey) ?>" data-label="<?= project_page_escape($projectType['label']) ?>" data-count="<?= $projectType['count'] ?>"><?= project_page_escape($projectType['label']) ?> (<?= $projectType['count'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="projects-search"><span aria-hidden="true">⌕</span><input type="search" id="projectSearch" placeholder="Search project..." aria-label="Search projects"></label>
    </div>

    <div class="projects-grid" id="projectsGrid">
        <?php foreach ($projectItems as $index => $project):
            $title = (string)($project['title'] ?? 'Untitled Project');
            $roleCategory = (string)($project['roleCategory'] ?? 'Other');
            $filterKey = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $roleCategory));
            $projectCategory = (string)($project['category'] ?? '');
            $projectTypeLabel = trim((string)($project['projectType'] ?? ''));
            $projectType = $projectTypeLabel !== '' ? $projectTypeKey($projectTypeLabel) : 'uncategorized';
            $summary = (string)($project['summary'] ?? '');
            $company = (string)($project['company'] ?? '');
            $period = (string)($project['period'] ?? '');
            $skills = is_array($project['skills'] ?? null) ? $project['skills'] : [];
            $roleCardImages = [
                'quality assurance' => 'assets/images/projects/card-qa.svg',
                'system analyst' => 'assets/images/projects/card-analysis.svg',
                'developer' => 'assets/images/projects/card-development.svg',
            ];
            $projectImages = is_array($project['documentationImages'] ?? null) ? $project['documentationImages'] : [];
            $cardImage = '';
            foreach ($projectImages as $projectImage) {
                if (!empty($projectImage['src'])) { $cardImage = (string)$projectImage['src']; break; }
            }
            if ($cardImage === '') $cardImage = $roleCardImages[strtolower($roleCategory)] ?? 'assets/images/projects/card-qa.svg';
            $detailUrl = 'index.php?page=project-detail&id=' . rawurlencode((string)($project['id'] ?? $index));
            $searchText = strtolower($title . ' ' . $roleCategory . ' ' . $projectCategory . ' ' . $projectTypeLabel . ' ' . $summary . ' ' . $company . ' ' . implode(' ', $skills));
        ?>
        <a class="projects-card" href="<?= project_page_escape($detailUrl) ?>" data-project-card data-category="<?= project_page_escape($filterKey) ?>" data-project-type="<?= project_page_escape($projectType) ?>" data-search="<?= project_page_escape($searchText) ?>" aria-label="View project: <?= project_page_escape($title) ?>">
            <div class="projects-card-image" aria-hidden="true">
                <img class="projects-card-cover" src="<?= project_page_escape($cardImage) ?>" alt="" loading="lazy">
                <span class="projects-card-category"><?= project_page_escape($roleCategory) ?></span>
            </div>
            <div class="projects-card-body">
                <div class="projects-card-company"><?= project_page_escape($company) ?></div>
                <h2><?= project_page_escape($title) ?></h2>
                <p><?= project_page_escape($summary) ?></p>
                <div class="projects-card-meta">
                    <span><b aria-hidden="true">↗</b><?= project_page_escape($roleCategory) ?></span>
                    <?php if ($period !== ''): ?><span><b aria-hidden="true">◷</b><?= project_page_escape($period) ?></span><?php endif; ?>
                </div>
                <div class="projects-card-bottom">
                    <div class="projects-tags"><?php foreach (array_slice($skills, 0, 3) as $skill): ?><span><?= project_page_escape($skill) ?></span><?php endforeach; ?></div>
                    <span class="projects-details-link">View Details <span aria-hidden="true">→</span></span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="projects-empty" id="projectsNoResults" hidden>No projects match these filters.</div>
</section>
<script src="assets/js/projects.js"></script>
