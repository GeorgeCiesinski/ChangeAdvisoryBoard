<?php

/**
 * @file
 * One-off: sanitize Terms of Reference, Chair Guide, and Requester Guide bodies.
 *
 * Usage (from project root):
 *   ddev drush php:script scripts/sanitize_guide_pages.php
 */

use Drupal\node\Entity\Node;

/**
 * Returns sanitized Terms of Reference HTML (nid 11).
 */
function sanitize_guide_pages_tor_body(): string {
  return <<<'HTML'
<p class="text-align-right"><em>Current as of January 01, 2024</em></p>
<h2>Mandate</h2>
<p class="p1">To minimize the risks associated with introducing change to service assets and configuration items by applying standardized methods and procedures.<a href="#note-i"><sup>i</sup></a></p>
<h2>Responsibilities</h2>
<ol>
<li><p class="p1">Establish, support, and promote a means of collecting change proposals for further review, study and approval.</p></li>
<li><p class="p1">Apply a systematic and transparent change management process to minimize the risk and negative impact of changes on the business.</p></li>
<li><p class="p1">Approve changes based on risk, priority and resource capacity; ensure on-going business activities are not negatively impacted.</p></li>
<li><p class="p1">Apply industry standard and best practice change management methodologies that are aligned to the business in order to facilitate changes as efficiently and as effectively as possible.</p></li>
</ol>
<h2>Governance</h2>
<p class="p1">The Change Advisory Board supports decision making and reports to the Chief Information Officer (executive sponsor) through the Head of IT Service Delivery.</p>
<h2>Scope</h2>
<p class="p1">Areas subject to change management include but are not limited to the following:</p>
<ul>
<li><p class="p1">Service Enhancements</p></li>
<li><p class="p1">Risk Avoidance</p></li>
<li><p class="p1">Maintenance/Upkeep</p></li>
<li><p class="p1">Error Correction</p></li>
<li><p class="p1">Compliance</p></li>
</ul>
<h2>Membership</h2>
<p class="p1">Board membership shall include representation from the following areas:</p>
<ul>
<li><p class="p1">IT Leadership (one vote), with at least one representative from:</p></li>
</ul>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Director, Applications</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Director, Infrastructure</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Director, Security</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Director, Service Desk</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Director, Project Management Office</p>
<ul>
<li><p class="p1">Infrastructure &amp; Operations (one vote), with at least one representative from:</p></li>
</ul>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Associate Director, Platform Services</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Associate Director, Network &amp; Operations</p>
<ul>
<li><p class="p1">Enterprise Applications (one vote), with at least one representative from:</p></li>
</ul>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Associate Director, Solutions Architecture</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Associate Director, Application Delivery</p>
<ul>
<li><p class="p1">Service Desk (one vote), with at least one representative from:</p></li>
</ul>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Associate Director, Client Support</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Manager, Technology Support</p>
<ul>
<li><p class="p1">Security (one vote), with at least one representative from:</p></li>
</ul>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Associate Director, Security Architecture</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Manager, IT Security</p>
<ul>
<li><p class="p1">Manager, Project Management Office (one vote)</p></li>
<li><p class="p1">Business representative (non-voting)</p></li>
</ul>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Primary business unit liaison</p>
<p class="p1"><span class="s3">&nbsp; &nbsp; o</span><span class="s2"> </span>Secondary business unit liaison</p>
<p class="p1">Attendance and participation are mandatory. Voting members may designate a proxy in extenuating situations such as vacation, illness, family emergencies, etc.</p>
<p class="p1">Standard meetings will be held weekly, emergency meetings will be held as required.</p>
<h2>Categorization:</h2>
<p class="p1">Changes will be categorized as follows:</p>
<table>
<thead>
<tr>
<th>&nbsp;</th>
<th><p class="p1"><strong>Impact of Change</strong></p><p class="p2">(People Affected)</p></th>
<th><p class="p1"><strong>Probability of Side Effects</strong></p><p class="p2">(Likelihood of Failure)</p></th>
</tr>
</thead>
<tbody>
<tr>
<td><p class="p1"><strong>1</strong> - Standard</p></td>
<td><p class="p1">Individuals <span class="s1">(1-10)</span></p></td>
<td><p class="p1">Low to Medium-low <span class="s1">(0-10%)</span></p></td>
</tr>
<tr>
<td rowspan="2"><p class="p1"><strong>2</strong> - Minor</p></td>
<td><p class="p1">Individuals <span class="s1">(1-10)</span></p></td>
<td><p class="p1">Medium to Medium-high <span class="s1">(11-30%)</span></p></td>
</tr>
<tr>
<td><p class="p1"><span class="s1">Small </span>(11-50)</p></td>
<td><p class="p1">Low to Medium-low <span class="s1">(0-10%)</span></p></td>
</tr>
<tr>
<td rowspan="3"><p class="p1"><strong>3</strong> - Significant</p></td>
<td><p class="p1">Individuals <span class="s1">(1-10)</span></p></td>
<td><p class="p1"><span class="s1">High </span>(&gt;=31%)</p></td>
</tr>
<tr>
<td><p class="p1"><span class="s1">Small </span>(11-50)</p></td>
<td><p class="p1">Medium to Medium-high <span class="s1">(11-30%)</span></p></td>
</tr>
<tr>
<td><p class="p1"><span class="s1">Medium </span>(51-250)</p></td>
<td><p class="p1">Low to Medium-low <span class="s1">(0-10%)</span></p></td>
</tr>
<tr>
<td rowspan="4"><p class="p1"><strong>4</strong> - Major</p></td>
<td><p class="p1"><span class="s1">Small </span>(11-50)</p></td>
<td><p class="p1"><span class="s1">High </span>(&gt;=31%)</p></td>
</tr>
<tr>
<td><p class="p1"><span class="s1">Medium </span>(51-250)</p></td>
<td><p class="p1">Medium to High <span class="s1">(&lt;=11%)</span></p></td>
</tr>
<tr>
<td><p class="p1"><span class="s1">Large </span>(251-500)</p></td>
<td><p class="p1">Low to Medium-high <span class="s1">(0-30%)</span></p></td>
</tr>
<tr>
<td><p class="p1">Organization-Wide <span class="s1">(501+)</span></p></td>
<td><p class="p1">Low to Medium <span class="s1">(0-20%)</span></p></td>
</tr>
<tr>
<td rowspan="2"><p class="p1"><strong>5</strong> - High-risk</p></td>
<td><p class="p1"><span class="s1">Large </span>(251-500)</p></td>
<td><p class="p1"><span class="s1">High </span>(&gt;=31%)</p></td>
</tr>
<tr>
<td><p class="p1">Organization-Wide <span class="s1">(501+)</span></p></td>
<td><p class="p1">Medium-high to High <span class="s1">(&gt;=21%)</span></p></td>
</tr>
</tbody>
</table>
<h2>Authority</h2>
<p class="p1">Erring on the side of caution, change authority (who needs to authorize a change) will be determined based on the following Probability and Impact Matrix scale:</p>
<img src="/sites/default/files/inline-images/impact-probability_0.png" data-entity-uuid="6e21ae6a-a5c3-49ff-b1c3-d97cb1900945" data-entity-type="file" alt="Impact vs Probability" width="1564" height="1340">
<p class="p1"><strong>NOTE:</strong> The term “change owner” refers to the Associate Director/Manager responsible for a system or service (regardless of where the technology components or professional capabilities may reside) and the term “change requestor” refers to the individual or individuals championing and/or implementing a change.</p>
<p class="p1"><strong>Important Note about Impact:</strong> Impact should be assessed based on the estimated clients affected by a change and not by the total number of clients provisioned to use the system or service. Where a reliable client estimate cannot be given, the total number of provisioned clients should be used. Effect on the business must be considered in the level of impact.</p>
<p class="p1"><strong>Important Note about Probability of Side Effects: </strong>Probability of side effects refers to the likelihood that a change will have negative consequences for clients. Changes that are complex and/or less common should receive a higher rating.</p>
<p class="p1"><strong>Success:</strong></p>
<p class="p1">Success is to be measured on a scale of one to three as follows:</p>
<ul>
<li><p class="p1">Was the change executed as planned or was there a deviation from the plan?</p></li>
<li><p class="p1">Did the change achieve the desired outcomes?</p></li>
<li><p class="p1">Were there any post-release issues for clients?</p></li>
</ul>
<p class="p1">Success is to be assessed within three weeks of the change being released and reported to IT leadership in quarterly performance metrics.</p>
<p class="p1"><strong>Urgency:</strong></p>
<p class="p1">Urgency for minor, major, and high-risk changes (standard changes are exempt) is to be assessed using the following scale:</p>
<table>
<thead>
<tr><th>Level</th><th>Rollout</th></tr>
</thead>
<tbody>
<tr><td><p class="p1">Emergency</p></td><td>Immediately</td></tr>
<tr><td>Urgent</td><td>Less than 3 days</td></tr>
<tr><td>Regular</td><td>3 or more days</td></tr>
</tbody>
</table>
<p class="p1">Urgency is to be measured from time of change <u>approval</u>.</p>
<h2>Documentation:</h2>
<p class="p1">All changes, regardless of scope and impact, are to be documented in a registry accessible to IT organization employees.</p>
<p class="p1">Required documentation is as follows:</p>
<table>
<thead>
<tr><th>Level</th><th>Key</th><th>Documentation</th></tr>
</thead>
<tbody>
<tr><td>Standard</td><td><div style="display:flex;gap:1rem;justify-content:center;"><div style="background-color:#d9d9d9;border:1px solid black;height:30px;width:30px;">&nbsp;</div></div></td><td>Ticket in Ticketing Tool</td></tr>
<tr><td>Minor</td><td><div style="display:flex;gap:1rem;justify-content:center;"><div style="background-color:#8DB3E2;border:1px solid black;height:30px;width:30px;">&nbsp;</div></div></td><td>Ticket in Ticketing Tool</td></tr>
<tr><td>Significant</td><td><div style="display:flex;gap:1rem;justify-content:center;"><div style="background-color:#C2D69B;border:1px solid black;height:30px;width:30px;">&nbsp;</div></div></td><td>Ticket in Ticketing Tool</td></tr>
<tr><td>Major</td><td><div style="display:flex;gap:1rem;justify-content:center;"><div style="background-color:#FABF8F;border:1px solid black;height:30px;width:30px;">&nbsp;</div><div style="background-color:#D99594;border:1px solid black;height:30px;width:30px;">&nbsp;</div></div></td><td>Request for Change</td></tr>
<tr><td>High Risk</td><td><div style="display:flex;gap:1rem;justify-content:center;"><div style="background-color:#FABF8F;border:1px solid black;height:30px;width:30px;">&nbsp;</div><div style="background-color:#D99594;border:1px solid black;height:30px;width:30px;">&nbsp;</div></div></td><td>Request for Change</td></tr>
<tr><td>Emergency</td><td><div style="display:flex;gap:1rem;justify-content:center;"><div style="background-color:#FABF8F;border:1px solid black;height:30px;width:30px;">&nbsp;</div><div style="background-color:#D99594;border:1px solid black;height:30px;width:30px;">&nbsp;</div></div></td><td>Request for Change</td></tr>
</tbody>
</table>
<h2>Scheduling:</h2>
<p class="p1">Where possible, changes are to be scheduled as follows:</p>
<table>
<thead>
<tr><th>Window</th><th>Type of Change</th></tr>
</thead>
<tbody>
<tr>
<td><p class="p1">Discretion of stakeholders</p></td>
<td><p class="p1">Standard</p></td>
</tr>
<tr>
<td><p class="p1"><em>Weekday early morning</em></p><p class="p1">(off-peak hours before the business day)</p></td>
<td><p class="p1">Standard</p><p class="p1">Minor</p><p class="p1">Significant</p></td>
</tr>
<tr>
<td><p class="p1"><em>Weekday nights</em></p><p class="p1">(after close of business through early morning)</p><p class="p1">&nbsp;</p><p class="p1"><em>Weekend nights</em></p><p class="p1">(after close of business through early morning)</p><p class="p1">&nbsp;</p><p class="p1"><em>Published maintenance windows</em></p><p class="p1">Advertised freeze-exempt or reduced-impact periods on the organizational calendar.</p></td>
<td><p class="p1">Standard</p><p class="p1">Minor</p><p class="p1">Significant</p><p class="p1">Major</p><p class="p1">High-risk</p></td>
</tr>
<tr>
<td><p class="p1">Discretion of the owning business unit based on risk to their own operations</p></td>
<td><p class="p1">Standard</p><p class="p1">Minor</p><p class="p1">Major</p><p class="p1">High-risk</p></td>
</tr>
<tr>
<td><p class="p1">Discretion of the Change Advisory Board based on risk</p></td>
<td><p class="p1">Emergency</p></td>
</tr>
</tbody>
</table>
<p class="p1"><strong>NOTE: </strong>Advance notice is to be provided to clients where appropriate.</p>
<h2>Change Moratoriums:</h2>
<p class="p1">Changes to systems and services are not to be scheduled during published business freeze periods (for example, the two weeks leading up to and the two weeks following a major operational cycle).</p>
<p class="p1">Changes to critical business applications (such as finance or core records systems) are not to be scheduled during critical business cycles without additional consultation and approval of senior management.</p>
<h2>Forward Schedule of Change:</h2>
<p class="p1">All major and high risk changes are to be posted in a register that is accessible to IT organization employees.</p>
<h2>Change Manager:</h2>
<p class="p1">It is the responsibility of the Chief Information Officer to appoint a Change Manager and a Deputy Change Manager for a two-year, renewable term.</p>
<p class="p1">Responsibilities of the Change Manager include the following:</p>
<ul>
<li><p class="p1">Receive, validate, and log all Major, High Risk and Emergency change requests</p></li>
<li><p class="p1">Convene and chair all Board meetings</p></li>
<li><p class="p1">Authorize changes after consideration of Board advice</p></li>
<li><p class="p1">Maintain a change registry and forward schedule of change</p></li>
<li><p class="p1">Track all changes through to completion</p></li>
<li><p class="p1">Review changes to ensure they met their objectives</p></li>
<li><p class="p1">Analyze records to determine trends or issues</p></li>
<li><p class="p1">Close off changes once complete</p></li>
<li><p class="p1">Produce regular and accurate management reports</p></li>
<li><p class="p1">Act as the tie-breaking vote in the event the Board is deadlocked</p></li>
</ul>
<p class="p1"><strong>IMPORTANT:</strong> One may not serve as Change Manager for his or her own changes. In such cases, authority passes to the Deputy Change Manager.</p>
<h2>Communication:</h2>
<p class="p1">An agenda is to be forwarded by the Chair to all Board Members at least one business day in advance of each meeting. Meeting minutes, proposals, reports, and other relevant documents are to be kept by the Change Manager and published within two days of approval.</p>
<h2>Decision Making:</h2>
<p class="p1">Authority rests with the Change Manager after consideration of advice given by the Change Advisory Board. Quorum shall be defined as 4 of the Board’s 6 voting members. As deemed appropriate, recommendations, decisions, and/or updates emanating from the Board will be shared with the Chief Information Officer.</p>
<h2>Change Management Process:</h2>
<p class="p1">Enhancements to the Change Management process are to be tabled and discussed at Change Advisory Board meetings. Acceptance requires approval from 90% of the Board’s voting membership, the approval of all Directors sitting on the Board, and an endorsement from the Chief Information Officer.</p>
<p class="p1"><strong>NOTE:</strong> The Change Advisory Board is to review its Terms of Reference on an annual basis for relevancy.</p>
<h2>Metrics and Measures:&nbsp;</h2>
<p class="p1">In quarterly intervals, the Chair is to produce accurate activity reports for the Board and the Chief Information Officer to review.</p>
<h2>Sub-committees:</h2>
<p class="p1">As it deems necessary, the Board may create sub-committees to fulfill its responsibilities. One or more Board members must chair a sub-committee. Sub-committee membership is not restricted to Board members.</p>
<p class="p1" id="note-i"><sup>i</sup> Change is defined as any addition, modification, or removal of a planned or supported service, service component, or associated documentation.</p>
HTML;
}

/**
 * Applies shared Chair/Requester guide copy fixes.
 */
function sanitize_guide_pages_fix_guide_html(string $html): string {
  $replacements = [
    'It is recommended to view this website in Google Chrome for the time being as you may experience visual bugs in other browsers. Improved support for more browsers is coming in the future.' =>
    'It is recommended to view this website in a modern desktop browser. You may experience visual bugs in older browsers.',
    'All sections marked by an asterix (*) are required.' =>
    'All sections marked by an asterisk (*) are required.',
    'The Change Requests table displays All Change Requests to users logged in as the chair. This table can be filtered to show specific change requests, and can be sorted by any of the heading.' =>
    'The Change Requests table displays change requests available to your role. This table can be filtered to show specific change requests, and can be sorted by any of the headings.',
  ];

  return strtr($html, $replacements);
}

$updates = [
  11 => [
    'label' => 'Terms of Reference',
    'body' => sanitize_guide_pages_tor_body(),
    'format' => 'full_html',
  ],
];

foreach ([12 => 'Chair Guide', 13 => 'Requester Guide'] as $nid => $label) {
  $node = Node::load($nid);
  if (!$node) {
    throw new \RuntimeException("Node $nid ($label) not found.");
  }
  $current = (string) $node->get('body')->value;
  $updates[$nid] = [
    'label' => $label,
    'body' => sanitize_guide_pages_fix_guide_html($current),
    'format' => (string) $node->get('body')->format ?: 'basic_html',
  ];
}

foreach ($updates as $nid => $data) {
  $node = Node::load($nid);
  if (!$node) {
    throw new \RuntimeException("Node $nid ({$data['label']}) not found.");
  }

  $node->set('body', [
    'value' => $data['body'],
    'format' => $data['format'],
  ]);
  $node->setNewRevision(TRUE);
  $node->setRevisionLogMessage('Sanitize demo content: remove org-identifying language and product names.');
  $node->save();
  print "Updated nid $nid ({$data['label']}).\n";
}

print "Done.\n";
