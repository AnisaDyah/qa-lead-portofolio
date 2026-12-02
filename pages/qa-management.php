<!-- <section class="page-intro"><p class="eyebrow">WORKSPACE / MANAGEMENT</p><h1>Quality from planning<br>to <span>release readiness.</span></h1><p class="lead">A practical combination of management discipline and hands-on technical understanding.</p></section>
<section class="editorial-list management-list">
<?php $items = [
['Test planning & strategy','Reviewing scope, requirements, dependencies, risks, environments, timelines, and entry/exit criteria to establish a realistic test approach.'],
['Resource & task coordination','Distributing work by business flow and priority, monitoring capacity, following up progress, and making ownership clear across the team.'],
['Execution & defect control','Monitoring coverage and execution, reviewing test evidence, validating defects, coordinating retests, and escalating blockers with context.'],
['Reporting & release support','Summarizing pass/fail status, outstanding defects, risks, dependencies, and readiness considerations so stakeholders can make informed decisions.']
]; foreach ($items as $i=>$item): ?>
<article class="editorial-row"><div class="row-meta"><span><?= sprintf('%02d',$i+1) ?></span><small>QA DELIVERY</small></div><div class="row-content"><h2><?= e($item[0]) ?></h2><p><?= e($item[1]) ?></p></div></article>
<?php endforeach; ?></section>
<section class="process-strip"><p class="eyebrow">HOW I STRUCTURE QA DELIVERY</p><div>Understand requirements <b>→</b> Assess risks <b>→</b> Plan & prepare <b>→</b> Execute & monitor <b>→</b> Report & improve</div></section>
<p class="confidential-note">This page describes QA management practices. Add anonymized artifacts and verified outcomes before public release.</p> -->

<link rel="stylesheet" href="assets/css/management.css">
<div class="page-intro management-intro">
    <div class="eyebrow">WORKSPACE / MANAGEMENT</div>
    <h1>Management<br><span>And Leadership</span></h1>
    <p class="lead">How I lead, organize, and ensure quality in software development through effective QA management, team coordination, and continuous improvement.</p>
</div>

<section class="management-section" aria-labelledby="agile-workflow-title">
    <div class="management-section-heading">
        <div>
            <div class="eyebrow">QA Workflow</div>
            <h2 id="agile-workflow-title">QA Lead Workflow in Scrum / Agile</h2>
        </div>
        <p>My role as QA Lead throughout the Agile development lifecycle, from planning to release, in collaboration with the Scrum team.</p>
    </div>

    <div class="qa-workflow">
        <div class="qa-workflow-line" aria-hidden="true"></div>

        <article class="qa-workflow-step">
            <div class="qa-step-content qa-step-empty"></div>
            <div class="qa-step-marker"><span>01</span></div>
            <div class="qa-step-content">
                <div class="qa-step-card">
                    <h3><span>▣</span> Preparation</h3>
                    <ul>
                        <!-- <li>Review user stories and acceptance criteria</li>
                        <li>Identify risks and testing needs</li>
                        <li>Define QA strategy and test plan</li>
                        <li>Align scope, timeline, and resources with the Scrum team</li> -->
                        <li>Gather and clarify business requirements with business users.</li>
                        <li>Analyze BRDs Document and system blueprints.</li>
                        <li>Define acceptance criteria.</li>
                        <li>Align project scope, timelines, and resources with the Scrum team.</li>
                    </ul>
                </div>
                <div class="qa-step-doc"><strong>Key outputs</strong><span>Requirement Clarification Notes</span><span>QA Scope, Timeline, & Resource Plan</span></div>
            </div>
        </article>

        <article class="qa-workflow-step">
            <div class="qa-step-content">
                <div class="qa-step-card">
                    <h3><span>▱</span> Design</h3>
                    <ul>
                        <!-- <li>Review and ensure testability in UI/UX and system design</li>
                        <li>Define test approach</li>
                        <li>Plan regression testing for existing features</li> -->
                        <li>Define QA strategy and prepare test plans.</li>
                        <li>Develop test scenarios and test cases.</li>
                        <li>Review test preparation requirements and readiness.</li>
                    </ul>
                </div>
                <div class="qa-step-doc"><strong>Key outputs</strong><span>Test Plan Document</span><span>Test Case & Scenario</span><span>QA Dashbaord Monitoring</span></div>
            </div>
            <div class="qa-step-marker"><span>02</span></div>
            <div class="qa-step-content qa-step-empty"></div>
        </article>

        <article class="qa-workflow-step">
            <div class="qa-step-content qa-step-empty"></div>
            <div class="qa-step-marker"><span>03</span></div>
            <div class="qa-step-content">
                <div class="qa-step-card">
                    <h3><span>&lt;/&gt;</span> Development</h3>
                    <ul>
                        <!-- <li>Design and prepare test scenarios and test data</li>
                        <li>Set up and maintain test environment</li>
                        <li>Monitor testing progress (coverage, defects, blockers)</li> -->
                        <li>Prepare and manage test data.</li>
                        <li>Set up and maintain test environments.</li>
                        <li>Monitor test scenario alignment with system implementation.</li>
                    </ul>
                </div>
                <div class="qa-step-doc"><strong>Key outputs</strong><span>Test Data</span><span>Test Environment Readiness</span><span>Test Scenario Implementation Mapping</span></div>
            </div>
        </article>

        <article class="qa-workflow-step">
            <div class="qa-step-content">
                <div class="qa-step-card">
                    <h3><span>⚗</span> Testing</h3>
                    <ul>
                        <!-- <li>Lead test execution</li>
                        <li>Coordinate functional, integration, regression, API, and performance testing</li>
                        <li>Manage and track defects in JIRA</li> -->
                        <li>Lead SIT and UAT execution.</li>
                        <li>Monitor testing progress, including coverage, defects, and blockers.</li>
                        <!-- <li>Coordinate functional, integration, regression, API, and performance testing.</li> -->
                        <li>Manage and track defects through JIRA.</li>
                    </ul>
                </div>
                <div class="qa-step-doc"><strong>Key outputs</strong><span>Test Execution Report</span><span>Defect / Issue Log</span><span>SIT & UAT Documentations</span></div>
            </div>
            <div class="qa-step-marker"><span>04</span></div>
            <div class="qa-step-content qa-step-empty"></div>
        </article>

        <article class="qa-workflow-step">
            <div class="qa-step-content qa-step-empty"></div>
            <div class="qa-step-marker"><span>05</span></div>
            <div class="qa-step-content">
                <div class="qa-step-card">
                    <h3><span>♧</span> Review</h3>
                    <ul>
                        <!-- <li>Review test results with the Scrum team (Developers, BA, PO)</li>
                        <li>Validate fixes and retest</li>
                        <li>Prepare test summary report</li>
                        <li>Analyze defect trends and quality metrics</li> -->
                        <li>Review test results and QA deliverables</li>
                        <li>Validate defect fixes and coordinate retesting.</li>
                        <li>Analyze defect trends and quality metrics.</li>
                        <li>Prepare test summary reports.</li>
                    </ul>
                </div>
                <div class="qa-step-doc"><strong>Key outputs</strong><span>UAT Approval / Sign-off</span><span>QA Release Recommendation</span></div>
            </div>
        </article>

        <article class="qa-workflow-step">
            <div class="qa-step-content">
                <div class="qa-step-card">
                    <h3><span>➤</span> Release</h3>
                    <ul>
                        <!-- <li>Validate release readiness based on quality standards</li>
                        <li>Monitor post-release issues</li>
                        <li>Provide improvement recommendations and lessons learned</li> -->
                        <li>Approve QA documents prior to release.</li>
                        <li>Monitor post-release readiness.</li>
                        <li>Perform post-deployment testing.</li>
                    </ul>
                </div>
                <div class="qa-step-doc"><strong>Key outputs</strong><span>QA Release Approval</span><span>QA Deliverables</span><span>Post-Deployment Validation Report</span></div>
            </div>
            <div class="qa-step-marker"><span>06</span></div>
            <div class="qa-step-content qa-step-empty"></div>
        </article>
    </div>
</section>

<section class="management-role-strip">
    <div class="management-role-heading">
        <div class="eyebrow">TEAM CONTRIBUTION</div>
        <h2>My Role in the Scrum Team</h2>
    </div>
    <p>Act as QA Lead who ensures quality is built in throughout the sprint by planning, coordinating, and driving testing activities in collaboration with the Product Owner, Scrum Master, Developers, and Business stakeholders.</p>
    <div class="management-deliverables">
        <h3>Key Deliverables</h3>
        <ul>
            <li>QA Strategy &amp; Test Plan</li>
            <li>Test Report &amp; Quality Metrics</li>
            <li>Test Scenario &amp; Test Case</li>
            <li>Release Readiness Validation</li>
            <li>Test Execution &amp; Defect Management</li>
            <li>Improvement &amp; Lessons Learned</li>
        </ul>
    </div>
</section>

<section class="management-competencies-section">
    <div class="management-section-heading">
        <div>
            <div class="eyebrow">LEADERSHIP</div>
            <h2>Leadership Competencies</h2>
        </div>
        <p>My key leadership and management capabilities to ensure effective, efficient, and high-quality QA delivery.</p>
    </div>

    <div class="management-competency-grid">
        <!-- <article class="management-competency panel">
            <span class="management-competency-icon">◎</span>
            <h3>QA Strategy &amp; Governance</h3>
            <p>Define QA strategy, standards, SOPs, and quality guidelines.</p>
            <div class="management-example"><strong>Example in practice</strong><p>Established QA department operations by developing SOPs, defining testing standards, and setting quality measurement criteria.</p></div>
            <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
        </article>

        <article class="management-competency panel">
            <span class="management-competency-icon">♧</span>
            <h3>Team &amp; Resource Management</h3>
            <p>Coordinate the QA team, assign tasks, manage workload, and drive team performance.</p>
            <div class="management-example"><strong>Example in practice</strong><p>Coordinated Trade Finance testing activities and managed the distribution and progress of approximately 6,000 test scenarios across LC, Bank Guarantee, and Trade Finance.</p></div>
            <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
        </article>

        <article class="management-competency panel">
            <span class="management-competency-icon">▦</span>
            <h3>Test Planning &amp; Delivery</h3>
            <p>Plan testing activities, define scope and timeline, coordinate SIT/UAT, and ensure release readiness.</p>
            <div class="management-example"><strong>Example in practice</strong><p>Prepared test plans and schedules, reviewed business requirements, coordinated SIT/UAT, and prepared test data using SQL.</p></div>
            <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
        </article>

        <article class="management-competency panel">
            <span class="management-competency-icon">▥</span>
            <h3>Quality Monitoring &amp; Performance</h3>
            <p>Define KPIs, monitor test coverage and defect metrics, maintain quality dashboards, and report progress.</p>
            <div class="management-example"><strong>Example in practice</strong><p>Monitored execution results for approximately 6,000 Trade Finance scenarios, tracked pass/fail/drop status, and supported performance testing using JMeter.</p></div>
            <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
        </article>

        <article class="management-competency panel">
            <span class="management-competency-icon">⬡</span>
            <h3>Risk &amp; Issue Management</h3>
            <p>Identify risks, prioritize defects, escalate blockers, and drive mitigation plans.</p>
            <div class="management-example"><strong>Example in practice</strong><p>Logged and tracked defects in JIRA during SIT/UAT, coordinated issue clarification, followed up unresolved defects, and supported regression after fixes.</p></div>
            <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
        </article>

        <article class="management-competency panel">
            <span class="management-competency-icon">⌁</span>
            <h3>Stakeholder Collaboration</h3>
            <p>Work closely with Developers, BA, PO, PM, and Business Users to align quality and delivery goals.</p>
            <div class="management-example"><strong>Example in practice</strong><p>Collaborated with technical and business teams to clarify requirements, review UAT results and evidence, validate fixes, and communicate testing status.</p></div>
            <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
        </article> -->

<!-- 1. Strategic Thinking & Planning -->
<article class="management-competency panel">
    <span class="management-competency-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="9"/>
            <circle cx="12" cy="12" r="5"/>
            <circle cx="12" cy="12" r="1"/>
        </svg>
    </span>
    <h3>Strategic Thinking &amp; Planning</h3>
    <p>Build QA workflows, establish standards, set delivery milestones, and balance team resources.</p>
    <div class="management-example">
        <strong>Example in practice</strong>
        <ul>
            <li>Established QA workflows and standards for projects without existing QA processes.</li>
            <li>Defined realistic timelines, milestones, and Definition of Done criteria.</li>
            <li>Balanced team workloads across concurrent projects through resource planning.</li>
        </ul>
    </div>
    <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
</article>


<!-- 2. Team Leadership & Development -->
<article class="management-competency panel">
    <span class="management-competency-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
    </span>
    <h3>Team Leadership &amp; Development</h3>
    <p>Guide team members through clear direction, hands-on support, collaboration, and knowledge sharing.</p>
    <div class="management-example">
        <strong>Example in practice</strong>
        <ul>
            <li>Coordinated QA activities and distributed testing responsibilities across teams.</li>
            <li>Provided hands-on guidance on project scope, business processes, and testing expectations.</li>
            <li>Collaborated with developers to prepare test data and environments.</li>
            <li>Paired junior members with experienced peers to build team capabilities.</li>
        </ul>
    </div>
    <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
</article>


<!-- 3. Communication & Stakeholder Management -->
<article class="management-competency panel">
    <span class="management-competency-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>
        </svg>
    </span>
    <h3>Communication &amp; Stakeholder Management</h3>
    <p>Align technical and business teams, resolve delivery blockers, and communicate project expectations clearly.</p>
    <div class="management-example">
        <strong>Example in practice</strong>
        <ul>
            <li>Facilitated QA–development discussions to resolve testing blockers and critical defects.</li>
            <li>Explained testing constraints, dependencies, and timeline risks to stakeholders.</li>
            <li>Aligned stakeholders on issue priorities and realistic delivery expectations.</li>
        </ul>
    </div>
    <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
</article>


<!-- 4. Decision-Making & Problem-Solving -->
<article class="management-competency panel">
    <span class="management-competency-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M9 18h6M10 22h4M8 14.5a7 7 0 1 1 8 0c-.8.6-1 1.1-1 1.5H9c0-.4-.2-.9-1-1.5z"/>
            <path d="m10 9 2 2 3-3"/>
        </svg>
    </span>
    <h3>Decision-Making &amp; Problem-Solving</h3>
    <p>Prioritize projects, allocate resources, and select testing approaches based on project needs and constraints.</p>
    <div class="management-example">
        <strong>Example in practice</strong>
        <ul>
            <li>Prioritized project assignments across teams handling concurrent projects.</li>
            <li>Evaluated alternative approaches for scenarios blocked by development limitations.</li>
            <li>Selected testing methods based on application architecture and requirements.</li>
        </ul>
    </div>
    <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
</article>


<!-- 5. Risk Management & Accountability -->
<article class="management-competency panel">
    <span class="management-competency-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
            <path d="M12 8v4M12 16h.01"/>
        </svg>
    </span>
    <h3>Risk Management &amp; Accountability</h3>
    <p>Identify delivery risks, track mitigation actions, and drive accountability through continuous follow-up.</p>
    <div class="management-example">
        <strong>Example in practice</strong>
        <ul>
            <li>Tracked defect fixes and development progress to resolve testing blockers.</li>
            <li>Documented testing risks and mitigation plans in test plans.</li>
            <li>Followed up on outstanding risks, dependencies, and mitigation actions.</li>
            <li>Led retrospectives to address root causes and prevent recurring process gaps.</li>
        </ul>
    </div>
    <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
</article>


<!-- 6. Adaptability & Continuous Improvement -->
<article class="management-competency panel">
    <span class="management-competency-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M20 7v5h-5M4 17v-5h5"/>
            <path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2"/>
        </svg>
    </span>
    <h3>Adaptability &amp; Continuous Improvement</h3>
    <p>Adapt testing strategies to system changes and improve processes to meet evolving project needs.</p>
    <div class="management-example">
        <strong>Example in practice</strong>
        <ul>
            <li>Refined test scenarios to reflect actual system implementation and changing requirements.</li>
            <li>Evaluated alternative testing approaches to match system behavior and project needs.</li>
            <li>Improved testing practices to maintain relevant scenarios and effective execution.</li>
        </ul>
    </div>
    <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
</article>


    </div>
</section>


<!-- =====================================================
     QA MANAGEMENT TOOLKIT
===================================================== -->
<section class="management-toolkit-section">

    <div class="management-section-heading">
        <div>
            <div class="eyebrow">TOOLS &amp; PLATFORMS</div>
            <h2>QA Management Toolkit</h2>
        </div>
        <p>
            Tools and platforms I use to organize testing activities,
            manage quality, monitor progress, and maintain project knowledge.
        </p>
    </div>

   
<div class="management-toolkit-grid">

    <!-- NOTION -->
    <article class="management-tool-card panel">
        <div class="management-tool-identity">
            <img
                src="https://cdn.simpleicons.org/notion"
                alt="Notion logo"
                class="management-tool-logo"
            >
            <h3>Notion</h3>
        </div>

        <h4>Knowledge Management</h4>
        <div class="management-tool-tags">
            <span class="management-tool-tag">Meeting Notes</span>
            <span class="management-tool-tag">Project Documentation</span>
            <span class="management-tool-tag">Task &amp; Timeline Tracking</span>
            <span class="management-tool-tag">Knowledge Management</span>
            <span class="management-tool-tag">Personal Task Planning</span>
        </div>

        <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
    </article>

    <!-- JIRA -->
    <article class="management-tool-card panel">
        <div class="management-tool-identity">
            <img
                src="https://cdn.simpleicons.org/jira"
                alt="Jira logo"
                class="management-tool-logo"
            >
            <h3>JIRA</h3>
        </div>

        <h4>Issue &amp; Defect Management</h4>
        <div class="management-tool-tags">
            <span class="management-tool-tag">Testing Schedules</span>
            <span class="management-tool-tag">QA Deliverables</span>
            <span class="management-tool-tag">Defect Tracking</span>
            <span class="management-tool-tag">Issue Prioritization</span>
        </div>

        <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
    </article>

    <!-- QASE -->
    <article class="management-tool-card panel">
        <div class="management-tool-identity">
            <img
                src="https://cdn.simpleicons.org/qase"
                alt="Qase logo"
                class="management-tool-logo"
            >
            <h3>Qase</h3>
        </div>

        <h4>Test Management</h4>
        <div class="management-tool-tags">
            <span class="management-tool-tag">Test Case Management</span>
            <span class="management-tool-tag">Test Suite Organization</span>
            <span class="management-tool-tag">Test Execution</span>
            <span class="management-tool-tag">Test Result Tracking</span>
        </div>

        <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
    </article>

    <!-- EXCEL -->
    <article class="management-tool-card panel">
        <div class="management-tool-identity">
            <span class="management-tool-logo excel-logo" aria-label="Microsoft Excel logo">
                <svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" role="img">
                    <path fill="#185C37" d="M26 5h17a2 2 0 0 1 2 2v34a2 2 0 0 1-2 2H26z"/>
                    <path fill="#21A366" d="M26 10h14v28H26z"/>
                    <path fill="#107C41" d="M26 15h10v18H26z"/>
                    <path fill="#33C481" d="M26 5h-5v38h5z"/>
                    <path fill="#107C41" d="M4 10.5 26 7v34L4 37.5z"/>
                    <path fill="#fff" d="m9 17 4.2-.3 3.1 5.3 3.2-6 4.2-.3-5.2 8.2 5.3 8.3-4.4-.3-3.2-5.9-3.3 5.5-4.3-.3 5.3-7.6z"/>
                </svg>
            </span>
            <h3>Spreadsheet (Excel)</h3>
        </div>

        <h4>Planning &amp; Monitoring</h4>
        <div class="management-tool-tags">
            <span class="management-tool-tag">Test Execution Reports</span>
            <span class="management-tool-tag">QA Dashboards</span>
            <span class="management-tool-tag">Test Coverage Analysis</span>
            <span class="management-tool-tag">Quality Metrics</span>
            <span class="management-tool-tag">Defect Trends</span>
        </div>

        <a class="text-link" href="index.php?page=documentation">Related documentation ↗</a>
    </article>

</div>

</section>


<!-- =====================================================
     AI IN QUALITY ENGINEERING
===================================================== -->
<section class="management-ai-section">

    <div class="management-section-heading">
        <div>
            <div class="eyebrow">AI-ASSISTED</div>
            <h2>AI in QA Process</h2>
        </div>
        <p>
            AI is a supporting tool, not the decision-maker.
            All QA deliverables and final approvals remain my responsibility.
        </p>
    </div>

    
</section>


<!-- HUMAN-LED, AI-ASSISTED -->

<!-- HUMAN-LED, AI-ASSISTED -->
<section class="ai-qa-ownership">

    <!-- <div class="ai-ownership-header">
        <h3>Human-Led, AI-Assisted</h3>
    </div> -->

    <div class="ai-ownership-steps">

        <!-- CREATE -->
        <div class="ai-ownership-step">
            <svg class="ai-ownership-icon" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z"/>
                <path d="M5 21h14"/>
            </svg>

            <h4>CREATE</h4>
            <p>
                I develop test plans and scenarios, document QA knowledge
                in Notion, and manage project activities in JIRA.
            </p>
        </div>

        <!-- AI ASSISTS -->
        <div class="ai-ownership-step">
            <!-- AI Sparkles Icon -->
            <svg class="ai-ownership-icon" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z"/>
                <path d="m19 14 1.1 2.9L23 18l-2.9 1.1L19 22l-1.1-2.9L15 18l2.9-1.1L19 14Z"/>
                <path d="m5 2 .8 2.2L8 5l-2.2.8L5 8l-.8-2.2L2 5l2.2-.8L5 2Z"/>
            </svg>

            <h4>AI ASSISTS</h4>

           

            <p>
                GPT and Claude assist with Notion management,
                test coverage analysis, and error trend investigation and mitigation.
            </p>
             <div class="ai-ownership-tools">

                <img
                    src="assets/images/chatGPT.svg"
                    alt="ChatGPT"
                    class="ai-brand-icon"
                >

                <img
                    src="assets/images/claude.svg"
                    alt="Claude"
                    class="ai-brand-icon"
                >
            </div>
        </div>

        <!-- APPROVE -->
        <div class="ai-ownership-step">
            <svg class="ai-ownership-icon" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>

            <h4>APPROVE</h4>
            <p>
                I review the results and make all final decisions.
            </p>
        </div>

    </div>

    <!-- <div class="ai-ownership-note">
        AI is a supporting tool, not the decision-maker.
        All QA deliverables and final approvals remain my responsibility.
    </div> -->

</section>

