<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
admin_session();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>JARAA Content Admin</title>
<style>
:root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#152b3c;background:#f3f6fa;font-synthesis:none;--ink:#152b3c;--muted:#758596;--line:#e4eaf0;--blue:#147db5;--orange:#ec792d;--nav:#10283a;--surface:#fff}
*{box-sizing:border-box}body{margin:0;min-height:100vh}button,input,textarea,select{font:inherit}button{cursor:pointer}a{color:inherit;text-decoration:none}.hidden{display:none!important}
.login{display:grid;grid-template-columns:1fr 1fr;width:min(900px,94%);min-height:560px;margin:7vh auto;overflow:hidden;border:1px solid var(--line);border-radius:24px;background:#fff;box-shadow:0 30px 90px #0e27391a}
.login-brand{display:flex;flex-direction:column;justify-content:space-between;padding:44px;background:radial-gradient(circle at 80% 20%,#2d91c1,transparent 38%),linear-gradient(145deg,#10283a,#0c1a27);color:#fff}
.login-brand img{width:80px;height:auto}.login-brand .eyebrow{color:#ffb77f;font-size:11px;font-weight:900;letter-spacing:.18em;text-transform:uppercase}.login-brand h1{margin:20px 0 10px;font-size:clamp(34px,4vw,48px);line-height:1.04}.login-brand p{max-width:320px;color:#c3d4df}.login-feature{margin-top:auto;padding-top:50px;color:#9eb8c9;font-size:12px;line-height:1.8}
.login-form{align-self:center;padding:clamp(28px,5vw,58px)}.login-form h2{margin:0 0 8px;font-size:26px}.login-form>p{margin:0 0 28px;color:var(--muted)}
.admin-layout{display:grid;grid-template-columns:250px minmax(0,1fr);min-height:100vh}
.sidebar{position:sticky;top:0;display:flex;flex-direction:column;height:100vh;padding:25px 17px;background:var(--nav);color:#eaf2f7}
.brand{display:flex;align-items:center;gap:12px;padding:4px 8px 27px}.brand img{width:45px;height:45px;object-fit:contain}.brand strong{display:block;font-size:15px;letter-spacing:.13em}.brand small{display:block;margin-top:2px;color:#8da9bb;font-size:9px;font-weight:800;letter-spacing:.16em}
.nav-label{margin:0 10px 10px;color:#809bad;font-size:9px;font-weight:900;letter-spacing:.18em}
.tabs{display:grid;gap:6px}.tabs button{display:flex;align-items:center;gap:12px;width:100%;padding:12px;border:1px solid transparent;border-radius:9px;background:transparent;color:#b9c9d4;text-align:left;font-size:13px;font-weight:750;transition:.2s}
.tabs button:hover{background:#ffffff0b;color:#fff}.tabs button.active{background:#ffffff14;border-color:#ffffff12;color:#fff}.nav-icon{display:grid;place-items:center;width:25px;height:25px;border-radius:7px;background:#ffffff0c;font-size:14px}
.sidebar-bottom{margin-top:auto;padding:16px 9px 5px;border-top:1px solid #ffffff18}.storage-status{display:flex;align-items:center;gap:8px;color:#bbd2df;font-size:10px;font-weight:900;letter-spacing:.1em}.storage-status i{width:7px;height:7px;border-radius:50%;background:#63d5a5;box-shadow:0 0 12px #63d5a588}.side-links{display:grid;gap:10px;margin-top:16px}.side-links a{color:#9cb2c1;font-size:12px}.side-links a:hover{color:#fff}
.workspace{min-width:0;padding:28px clamp(18px,3vw,42px) 55px}.topbar{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:25px}.topbar h1{margin:0;font-size:24px;letter-spacing:-.03em}.topbar p{margin:4px 0 0;color:var(--muted);font-size:13px}.top-actions{display:flex;align-items:center;gap:9px}
.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:40px;padding:10px 15px;border:0;border-radius:8px;background:var(--blue);color:#fff;font-size:12px;font-weight:850;transition:.2s}.button:hover{filter:brightness(.94);transform:translateY(-1px)}.button.secondary{border:1px solid var(--line);background:#fff;color:#29465a}.button.danger{min-height:34px;padding:7px 11px;background:#fff1ef;color:#a33b2c}.button.small{min-height:34px;padding:7px 11px}.button.ghost{background:transparent;color:#426071}
.card{padding:24px;border:1px solid var(--line);border-radius:14px;background:var(--surface);box-shadow:0 9px 32px #10283c08}.panel{display:none}.panel.active{display:block}.panel>h2{margin:0 0 5px;font-size:19px}.muted{color:var(--muted)}.panel-intro{margin:0 0 22px;color:var(--muted);font-size:13px}.notice{display:none;margin:0 0 18px;padding:12px 15px;border:1px solid #bfe9d2;border-radius:9px;background:#edfaf2;color:#17633b;font-size:13px;font-weight:700}.notice.error{border-color:#f2cbc6;background:#fff1ef;color:#a93226}
.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.field{min-width:0}.field.full{grid-column:1/-1}.field label{display:block;margin:0 0 7px;color:#385267;font-size:12px;font-weight:850}.field input,.field textarea,.field select,.toolbar input,.toolbar select{width:100%;min-height:42px;padding:10px 12px;border:1px solid #d7e0e7;border-radius:8px;background:#fff;color:var(--ink);outline:none}.field input:focus,.field textarea:focus,.field select:focus,.toolbar input:focus,.toolbar select:focus{border-color:#62a8cc;box-shadow:0 0 0 3px #147db51a}.field textarea{min-height:160px;resize:vertical}.field input[type=file]{padding:8px}.check{display:flex!important;align-items:center;gap:9px}.check input{width:16px!important;min-height:0!important}.helper{margin:6px 0 0;color:var(--muted);font-size:11px}.form-actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:18px}
.metrics{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px;margin-bottom:18px}.metric{position:relative;overflow:hidden;padding:20px;border:1px solid var(--line);border-radius:13px;background:#fff}.metric:after{position:absolute;right:-16px;bottom:-38px;width:100px;height:100px;border-radius:50%;background:#e9f4f9;content:""}.metric-icon{display:grid;place-items:center;width:35px;height:35px;margin-bottom:20px;border-radius:10px;background:#eaf5fa;color:var(--blue);font-size:16px}.metric strong{display:block;font-size:30px;line-height:1;letter-spacing:-.04em}.metric span{display:block;margin-top:8px;color:var(--muted);font-size:11px;font-weight:800;letter-spacing:.04em}
.dashboard-grid{display:grid;grid-template-columns:1.3fr .7fr;gap:16px}.dashboard-card h2{margin:0;font-size:16px}.dashboard-card>p{margin:5px 0 17px;color:var(--muted);font-size:12px}.quick-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.quick-action{display:flex;align-items:center;gap:11px;padding:14px;border:1px solid var(--line);border-radius:10px;background:#fff;text-align:left}.quick-action:hover{border-color:#9fc8dd;background:#f8fcfe}.quick-action b{display:block;font-size:12px}.quick-action small{display:block;margin-top:3px;color:var(--muted);font-size:10px}.quick-action i{font-style:normal;font-size:19px}
.toolbar{display:flex;align-items:center;gap:10px;margin:18px 0 0}.toolbar input{max-width:360px}.toolbar select{width:auto;min-width:150px}.list,.items{display:grid;gap:10px;margin-top:16px}.items{grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:14px}.item{overflow:hidden;border:1px solid var(--line);border-radius:11px;background:#fff}.item img{display:block;width:100%;height:155px;object-fit:cover;background:#eef4f7}.item-copy{padding:12px}.item-copy strong{display:block;margin-bottom:8px}.item-copy p{margin:5px 0;color:var(--muted);font-size:12px;white-space:pre-wrap}.item-copy .button{margin-top:8px}.list-row{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 15px;border:1px solid var(--line);border-radius:10px;background:#fff}.list-row p{margin:5px 0 0;color:var(--muted);font-size:12px}.enquiry-row p{white-space:pre-wrap;overflow-wrap:anywhere}.list-row[hidden],.item[hidden]{display:none}
.editor-grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(260px,.7fr);align-items:start;gap:18px;margin-top:20px}.editor-grid form{min-width:0}.preview{position:sticky;top:22px;overflow:hidden;border:1px solid var(--line);border-radius:12px;background:#fff}.preview-label{padding:12px 15px;border-bottom:1px solid var(--line);color:var(--muted);font-size:10px;font-weight:900;letter-spacing:.13em}.preview img{display:block;width:100%;height:160px;object-fit:cover;background:#eef4f7}.preview-body{padding:17px}.preview time{color:var(--blue);font-size:10px;font-weight:900;text-transform:uppercase}.preview h3{margin:8px 0;font-size:18px;line-height:1.3}.preview p{color:#637687;font-size:12px;white-space:pre-wrap}.preview-placeholder{display:none}
.upload-preview{display:none;width:100%;max-width:260px;max-height:180px;margin-top:12px;border-radius:9px;object-fit:cover}.empty-state{grid-column:1/-1;padding:24px;border:1px dashed #d3dfe7;border-radius:10px;color:var(--muted);font-size:13px;text-align:center}.recent-list{display:grid;gap:9px}.recent-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--line);font-size:12px}.recent-row:last-child{border-bottom:0}.recent-row span{color:var(--muted)}
@media(max-width:1100px){.metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-grid{grid-template-columns:1fr}.editor-grid{grid-template-columns:1fr}.preview{position:static}}
@media(max-width:760px){.admin-layout{grid-template-columns:1fr}.sidebar{position:relative;height:auto;padding:12px 14px}.brand{padding:3px 3px 12px}.brand img{width:36px;height:36px}.tabs{display:flex;overflow:auto;gap:5px}.tabs button{width:auto;flex:0 0 auto;padding:9px 10px;font-size:11px}.nav-label,.sidebar-bottom{display:none}.workspace{padding:18px 14px 36px}.topbar{align-items:flex-start}.topbar h1{font-size:20px}.topbar p{font-size:11px}.top-actions .button{min-height:36px;padding:8px 10px;font-size:10px}.top-actions #exportButton{display:none}.fields{grid-template-columns:1fr}.field.full{grid-column:auto}.list-row{align-items:flex-start;flex-direction:column}.login{grid-template-columns:1fr;margin:3vh auto}.login-brand{min-height:210px;padding:26px}.login-brand h1{margin:12px 0 4px;font-size:34px}.login-feature{display:none}.login-form{padding:26px}.toolbar{align-items:stretch;flex-direction:column}.toolbar input,.toolbar select{max-width:none;width:100%}}
@media(max-width:420px){.metrics{gap:9px}.metric{padding:15px}.metric strong{font-size:25px}.metric-icon{margin-bottom:15px}.quick-actions{grid-template-columns:1fr}.top-actions{gap:5px}}
</style>
</head>
<body>
<main>
<section id="loginPanel" class="login">
 <div class="login-brand"><div><img src="../jaraa-global.png" alt="JARAA Global Engineering"><p class="eyebrow">JARAA · CONTENT STUDIO</p><h1>One place to manage your digital presence.</h1><p>Keep company details, project gallery, blog and hiring opportunities up to date.</p></div><div class="login-feature">SECURE ADMIN ACCESS · LOCAL FILE STORAGE</div></div>
 <div class="login-form"><h2>Welcome back</h2><p>Sign in to continue to your workspace.</p><div id="loginNotice" class="notice"></div>
  <form id="loginForm"><div class="field"><label for="loginUser">Admin username</label><input id="loginUser" name="username" required autocomplete="username"></div>
  <div class="field" style="margin-top:16px"><label for="loginPassword">Password</label><input id="loginPassword" name="password" type="password" required autocomplete="current-password"></div>
  <div class="form-actions"><button class="button" type="submit">Sign in to dashboard →</button><a class="button secondary" href="setup.php">Initial setup</a></div></form>
 </div>
</section>

<section id="adminPanel" class="hidden">
 <div class="admin-layout">
  <aside class="sidebar">
   <a class="brand" href="../" aria-label="JARAA website"><img src="../jaraa-global.png" alt=""><span><strong>JARAA</strong><small>CONTENT STUDIO</small></span></a>
   <p class="nav-label">WORKSPACE</p>
   <nav class="tabs" aria-label="Admin sections">
    <button type="button" class="active" data-tab="dashboard"><span class="nav-icon">⌂</span>Overview</button>
    <button type="button" data-tab="contacts"><span class="nav-icon">◎</span>Contact details</button>
    <button type="button" data-tab="gallery"><span class="nav-icon">▧</span>Project gallery</button>
    <button type="button" data-tab="blogs"><span class="nav-icon">▤</span>Blog articles</button>
    <button type="button" data-tab="jobs"><span class="nav-icon">✳</span>Careers &amp; jobs</button>
    <button type="button" data-tab="enquiries"><span class="nav-icon">✉</span>Enquiries</button>
    <button type="button" data-tab="account"><span class="nav-icon">◉</span>Account</button>
   </nav>
   <div class="sidebar-bottom"><div class="storage-status"><i></i>LOCAL STORAGE CONNECTED</div><div class="side-links"><a href="../careers.php" target="_blank" rel="noopener">Open public Careers ↗</a><a href="../" target="_blank" rel="noopener">Open public website ↗</a></div></div>
  </aside>
  <div class="workspace">
   <header class="topbar"><div><h1 id="pageTitle">Overview</h1><p id="pageSubtitle">Manage your website content and hiring activity.</p></div><div class="top-actions"><button class="button secondary" id="exportButton" type="button">↓ Export backup</button><a class="button secondary" href="../" target="_blank" rel="noopener">View website ↗</a><button class="button" id="logoutButton" type="button">Sign out</button></div></header>
   <div id="notice" class="notice" role="status"></div>

   <section class="panel active" id="tab-dashboard">
    <div class="metrics">
     <article class="metric"><span class="metric-icon">▤</span><strong id="metricPosts">0</strong><span>BLOG ARTICLES</span></article>
     <article class="metric"><span class="metric-icon">▧</span><strong id="metricGallery">0</strong><span>GALLERY PHOTOS</span></article>
     <article class="metric"><span class="metric-icon">✳</span><strong id="metricJobs">0</strong><span>OPEN VACANCIES</span></article>
     <article class="metric"><span class="metric-icon">◉</span><strong id="metricDrafts">0</strong><span>UNPUBLISHED DRAFTS</span></article>
     <article class="metric"><span class="metric-icon">✉</span><strong id="metricEnquiries">0</strong><span>ENQUIRIES</span></article>
    </div>
    <div class="dashboard-grid">
     <section class="card dashboard-card"><h2>Quick actions</h2><p>Jump directly into the next update.</p>
      <div class="quick-actions">
       <button class="quick-action" type="button" data-go="blogs"><i>＋</i><span><b>Write a blog</b><small>Create or edit an article</small></span></button>
       <button class="quick-action" type="button" data-go="gallery"><i>▧</i><span><b>Add project photos</b><small>Upload to your gallery</small></span></button>
       <button class="quick-action" type="button" data-go="jobs"><i>✳</i><span><b>Post a vacancy</b><small>Reach potential candidates</small></span></button>
       <button class="quick-action" type="button" data-go="contacts"><i>◎</i><span><b>Update contact info</b><small>Keep details current</small></span></button>
      </div>
     </section>
     <section class="card dashboard-card"><h2>Recent updates</h2><p>Your latest articles and vacancies.</p><div class="recent-list" id="recentList"></div></section>
     <section class="card dashboard-card"><h2>Recent enquiries</h2><p>Latest messages from the website contact form.</p><div class="recent-list" id="recentEnquiries"></div><button class="button secondary" type="button" data-go="enquiries">View all enquiries</button></section>
    </div>
   </section>

   <section class="panel card" id="tab-contacts"><h2>Contact information</h2><p class="panel-intro">Changes update the main contact section, map, and footer.</p>
    <form id="settingsForm"><div class="fields">
     <div class="field"><label for="company">Company name</label><input id="company" name="company" required maxlength="160"></div>
     <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" required maxlength="50"></div>
     <div class="field"><label for="email">Contact email</label><input id="email" name="email" type="email" required maxlength="254"></div>
     <div class="field full"><label for="address">Business address</label><textarea id="address" name="address" required maxlength="500" style="min-height:100px"></textarea></div>
    </div><div class="form-actions"><button class="button" type="submit">Save contact details</button></div></form>
   </section>

   <section class="panel card" id="tab-gallery"><h2>Project gallery</h2><p class="panel-intro">Showcase your work. JPG, PNG, WEBP, and GIF images up to 8 MB.</p>
    <form id="galleryForm"><div class="fields"><div class="field"><label for="galleryTitle">Photo caption <small>(optional)</small></label><input id="galleryTitle" name="title" maxlength="120" placeholder="e.g. Precision-machined component"></div><div class="field"><label for="galleryImage">Choose images</label><input id="galleryImage" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple required><p class="helper">Select one or more JPG, PNG, WEBP, or GIF images · up to 8 MB each</p><img class="upload-preview" id="galleryUploadPreview" alt="Selected gallery image preview"></div></div><div class="form-actions"><button class="button" type="submit">Upload gallery photos</button></div></form>
    <div class="toolbar"><input id="gallerySearch" type="search" placeholder="Search photo captions…" aria-label="Search gallery"></div><div id="galleryItems" class="items"></div>
   </section>

   <section class="panel card" id="tab-blogs"><h2>Blog studio</h2><p class="panel-intro">Write, preview, and publish manufacturing articles. Unpublished posts stay as drafts.</p>
    <div class="toolbar"><input id="postSearch" type="search" placeholder="Search article titles…" aria-label="Search blog articles"><select id="postStatus" aria-label="Filter blog status"><option value="all">All articles</option><option value="published">Published</option><option value="draft">Drafts</option></select></div>
    <div class="list" id="postItems"></div>
    <div class="editor-grid">
     <form id="postForm" class="card"><input type="hidden" name="id"><div class="fields">
      <div class="field full"><label for="postTitle">Article title</label><input id="postTitle" name="title" required maxlength="180" placeholder="A clear, engaging headline"></div>
      <div class="field"><label for="postDate">Publish date</label><input id="postDate" name="date" type="date" required></div>
      <div class="field"><label for="postImage">Cover image</label><input id="postImage" name="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif"><p class="helper">Optional · up to 8 MB</p></div>
      <div class="field full"><label for="postExcerpt">Short summary</label><textarea id="postExcerpt" name="excerpt" maxlength="500" style="min-height:78px" placeholder="A short introduction shown on the homepage"></textarea></div>
      <div class="field full"><label for="postBody">Article content</label><textarea id="postBody" name="body" required maxlength="30000" placeholder="Write the full article. Separate sections with blank lines."></textarea></div>
      <div class="field full"><label class="check"><input name="published" type="checkbox" checked> Publish this article now</label><p class="helper">Uncheck to save as a draft.</p></div>
     </div><div class="form-actions"><button class="button" type="submit">Save article</button><button class="button secondary" type="button" id="resetPost">New article</button></div></form>
     <aside class="preview"><div class="preview-label">LIVE ARTICLE PREVIEW</div><img id="postPreviewImage" alt="Blog cover preview"><div class="preview-body"><time id="postPreviewDate"></time><h3 id="postPreviewTitle">Your article headline</h3><p id="postPreviewExcerpt">Your article summary will appear here.</p><p id="postPreviewBody"></p></div></aside>
    </div>
   </section>

   <section class="panel card" id="tab-jobs"><h2>Careers &amp; vacancies</h2><p class="panel-intro">Publish, pause, or update opportunities on the separate public Careers page.</p>
    <form id="jobForm"><input type="hidden" name="id"><div class="fields">
     <div class="field"><label for="jobTitle">Job title</label><input id="jobTitle" name="title" required maxlength="160" placeholder="e.g. CNC Operator"></div>
     <div class="field"><label for="jobLocation">Location</label><input id="jobLocation" name="location" required maxlength="160" placeholder="Hosur, Tamil Nadu"></div>
     <div class="field"><label for="jobType">Employment type</label><input id="jobType" name="employmentType" required maxlength="80" placeholder="Full-time"></div>
     <div class="field"><label for="jobEmail">Application email</label><input id="jobEmail" name="email" type="email" required maxlength="254"></div>
     <div class="field full"><label for="jobDescription">Role overview and requirements</label><textarea id="jobDescription" name="description" required maxlength="12000" placeholder="Describe the role, responsibilities, experience, and qualifications."></textarea></div>
     <div class="field full"><label class="check"><input name="active" type="checkbox" checked> Show this vacancy on the Careers page</label></div>
    </div><div class="form-actions"><button class="button" type="submit">Save vacancy</button><button class="button secondary" type="button" id="resetJob">New vacancy</button><a class="button ghost" href="../careers.php" target="_blank" rel="noopener">Preview Careers ↗</a></div></form>
    <div class="toolbar"><input id="jobSearch" type="search" placeholder="Search job title or location…" aria-label="Search vacancies"><select id="jobStatus" aria-label="Filter vacancy status"><option value="all">All vacancies</option><option value="active">Open</option><option value="closed">Paused</option></select></div><div id="jobItems" class="list"></div>
   </section>

   <section class="panel card" id="tab-enquiries"><h2>Website enquiries</h2><p class="panel-intro">Contact form submissions are saved here, newest first.</p><div class="list" id="enquiryItems"></div></section>

   <section class="panel card" id="tab-account"><h2>Admin account</h2><p class="panel-intro">Verify your current password, then update your username, password, or both. Leave fields blank to keep them unchanged.</p>
    <form id="accountForm"><div class="fields">
     <div class="field full"><label for="accountCurrentPassword">Current password</label><input id="accountCurrentPassword" name="currentPassword" type="password" required autocomplete="current-password"></div>
     <div class="field"><label for="accountNewUsername">New username</label><input id="accountNewUsername" name="newUsername" minlength="3" maxlength="40" pattern="[a-zA-Z0-9._-]{3,40}" autocomplete="username"><p class="helper">3-40 letters, numbers, dots, underscores, or hyphens.</p></div>
     <div class="field"><label for="accountNewPassword">New password</label><input id="accountNewPassword" name="newPassword" type="password" minlength="12" maxlength="72" autocomplete="new-password"><p class="helper">Leave blank to keep the current password. New passwords must be 12-72 bytes.</p></div>
     <div class="field full"><label for="accountPasswordConfirmation">Confirm new password</label><input id="accountPasswordConfirmation" name="confirmation" type="password" minlength="12" maxlength="72" autocomplete="new-password"></div>
    </div><div class="form-actions"><button class="button" type="submit">Update account</button></div></form>
   </section>

  </div>
 </div>
</section>
</main>
<script>
(() => {
 let csrf = '';
 let content = null;
 const $ = selector => document.querySelector(selector);
 const notice = (message, isError = false, target = $('#notice')) => {
  target.textContent = message;
  target.classList.toggle('error', isError);
  target.style.display = 'block';
  if (target !== $('#loginNotice')) setTimeout(() => { target.style.display = 'none'; }, 5000);
 };
 async function request(action, values = {}, file = null) {
  let body;
  const headers = {};
  if (file) {
   body = new FormData();
   Object.entries(values).forEach(([key, value]) => { if (key !== 'image') body.append(key, value); });
   body.append('action', action);
   body.append('csrf', csrf);
   if (file instanceof FileList) {
    [...file].forEach(selectedFile => body.append('image[]', selectedFile));
   } else if (Array.isArray(file)) {
    file.forEach(selectedFile => body.append('image[]', selectedFile));
   } else {
    body.append('image', file);
   }
  } else {
   headers['Content-Type'] = 'application/json';
   body = JSON.stringify({ action, csrf, ...values });
  }
  const response = await fetch('api.php', { method: 'POST', headers, body, credentials: 'same-origin' });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || 'The request failed.');
  return result;
 }
 async function getContent() {
  const response = await fetch('api.php?action=content', { credentials: 'same-origin', cache: 'no-store' });
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || 'Unable to load website content.');
  content = result.content;
  render();
 }
 function element(tag, text, className) {
  const item = document.createElement(tag);
  if (text !== undefined) item.textContent = text;
  if (className) item.className = className;
  return item;
 }
 let postPreviewObjectUrl = '';
 let editingPostImage = '';
 function updatePostPreview() {
  const form = $('#postForm'), image = $('#postPreviewImage'), file = $('#postImage').files[0];
  if (postPreviewObjectUrl) URL.revokeObjectURL(postPreviewObjectUrl);
  postPreviewObjectUrl = '';
  if (file) {
   postPreviewObjectUrl = URL.createObjectURL(file);
   image.src = postPreviewObjectUrl;
   image.hidden = false;
  } else if (editingPostImage) {
   image.src = editingPostImage.indexOf('uploads/') === 0 ? '../' + editingPostImage : editingPostImage;
   image.hidden = false;
  } else {
   image.removeAttribute('src');
   image.hidden = true;
  }
  $('#postPreviewTitle').textContent = form.elements.title.value || 'Your article headline';
  $('#postPreviewDate').textContent = form.elements.date.value || 'Publish date';
  $('#postPreviewExcerpt').textContent = form.elements.excerpt.value || 'Your article summary will appear here.';
  const body = form.elements.body.value.trim();
  $('#postPreviewBody').textContent = body ? body.slice(0, 360) + (body.length > 360 ? '…' : '') : 'Your article content preview appears here.';
 }
 function applyFilter(listId, searchId, statusId, statusKey) {
  const list = $('#' + listId), query = $('#' + searchId).value.trim().toLowerCase();
  const status = statusId ? $('#' + statusId).value : 'all';
  const rows = [...list.querySelectorAll('[data-search]')];
  let visible = 0;
  rows.forEach(row => {
   const matches = row.dataset.search.includes(query) && (status === 'all' || row.dataset[statusKey] === status);
   row.hidden = !matches;
   if (matches) visible++;
  });
  let empty = list.querySelector('.filter-empty');
  if (rows.length && visible === 0) {
   if (!empty) { empty = element('p', 'No items match these filters.', 'empty-state filter-empty'); list.append(empty); }
  } else if (empty) empty.remove();
 }
 function addDeleteButton(parent, label, action, id, callback) {
  const button = element('button', label, 'button danger');
  button.type = 'button';
  button.addEventListener('click', async () => {
   if (!confirm('Delete this item? This cannot be undone.')) return;
   try {
    await request(action, { id });
    await getContent();
    notice('Deleted.');
    if (callback) callback();
   } catch (error) { notice(error.message, true); }
  });
  parent.append(button);
 }
 function render() {
  const settings = content.settings || {};
  ['company', 'phone', 'email', 'address'].forEach(key => { $('#' + key).value = settings[key] || ''; });
  const postsData = content.posts || [], galleryData = content.gallery || [], jobsData = content.jobs || [], enquiriesData = content.enquiries || [];
  $('#metricPosts').textContent = postsData.length;
  $('#metricGallery').textContent = galleryData.length;
  $('#metricJobs').textContent = jobsData.filter(job => job.active).length;
  $('#metricDrafts').textContent = postsData.filter(post => !post.published).length;
  $('#metricEnquiries').textContent = enquiriesData.length;
  const recent = [
   ...postsData.map(post => ({ title: post.title, type: post.published ? 'Blog · Published' : 'Blog · Draft', date: post.date || '' })),
   ...jobsData.map(job => ({ title: job.title, type: job.active ? 'Vacancy · Open' : 'Vacancy · Paused', date: '' }))
  ].slice(-5).reverse();
  const recentList = $('#recentList');
  recentList.replaceChildren();
  if (!recent.length) recentList.append(element('p', 'Your latest updates will appear here.', 'empty-state'));
  recent.forEach(item => {
   const row = element('div', undefined, 'recent-row');
   row.append(element('b', item.title), element('span', item.date ? item.type + ' · ' + item.date : item.type));
   recentList.append(row);
  });

  const appendEnquiry = (parent, enquiry, detailed) => {
   const row = element('article', undefined, 'list-row enquiry-row');
   const details = element('div');
   details.style.flex = '1';
   details.append(element('strong', enquiry.name || 'Website enquiry'));
   const summary = [enquiry.service, enquiry.phone].filter(Boolean).join(' · ');
   if (summary) details.append(element('p', summary));
   if (detailed && enquiry.message) details.append(element('p', enquiry.message));
   const submitted = new Date(enquiry.createdAt || '');
   if (!Number.isNaN(submitted.getTime())) details.append(element('small', submitted.toLocaleString()));
   row.append(details);
   const telephone = String(enquiry.phone || '').replace(/[^\d+]/g, '');
   if (telephone) {
    const call = element('a', 'Call', 'button secondary small');
    call.href = 'tel:' + telephone;
    row.append(call);
   }
   if (detailed) addDeleteButton(row, 'Delete', 'delete_enquiry', enquiry.id);
   parent.append(row);
  };
  const recentEnquiries = $('#recentEnquiries');
  recentEnquiries.replaceChildren();
  if (!enquiriesData.length) recentEnquiries.append(element('p', 'Website enquiries will appear here.', 'empty-state'));
  enquiriesData.slice(0, 3).forEach(enquiry => appendEnquiry(recentEnquiries, enquiry, false));

  const enquiryItems = $('#enquiryItems');
  enquiryItems.replaceChildren();
  if (!enquiriesData.length) enquiryItems.append(element('p', 'No website enquiries have been received yet.', 'empty-state'));
  enquiriesData.forEach(enquiry => appendEnquiry(enquiryItems, enquiry, true));

  const gallery = $('#galleryItems');
  gallery.replaceChildren();
  galleryData.forEach(image => {
   const card = element('article', undefined, 'item');
   card.dataset.search = (image.title || 'no caption').toLowerCase();
   const img = document.createElement('img'); img.src = '../' + image.image; img.alt = image.title || 'Gallery image'; img.loading = 'lazy'; card.append(img);
   const copy = element('div', undefined, 'item-copy'); copy.append(element('strong', image.title || 'No caption'));
   addDeleteButton(copy, 'Delete', 'delete_gallery', image.id);
   card.append(copy); gallery.append(card);
  });
  if (!galleryData.length) gallery.append(element('p', 'No gallery photos yet. Add your first project image above.', 'empty-state'));

  const posts = $('#postItems');
  posts.replaceChildren();
  postsData.forEach(post => {
   const row = element('article', undefined, 'list-row');
   row.dataset.search = `${post.title || ''} ${post.excerpt || ''}`.toLowerCase();
   row.dataset.status = post.published ? 'published' : 'draft';
   const info = element('div'); info.append(element('strong', post.title));
   info.append(element('p', `${post.date} · ${post.published ? 'Published' : 'Draft'}`));
   const actions = element('div', undefined, 'list-actions');
   const edit = element('button', 'Edit', 'button secondary'); edit.type = 'button';
   edit.addEventListener('click', () => {
    const form = $('#postForm');
    ['id', 'title', 'date', 'excerpt', 'body'].forEach(key => { form.elements[key].value = post[key] || ''; });
    form.elements.published.checked = Boolean(post.published);
    form.elements.image.value = '';
    editingPostImage = post.image || '';
    updatePostPreview();
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
   });
   actions.append(edit); addDeleteButton(actions, 'Delete', 'delete_post', post.id, () => { $('#postForm').reset(); editingPostImage = ''; updatePostPreview(); });
   row.append(info, actions); posts.append(row);
  });
  if (!postsData.length) posts.append(element('p', 'No blog articles yet. Create your first post below.', 'empty-state'));

  const jobs = $('#jobItems');
  jobs.replaceChildren();
  jobsData.forEach(job => {
   const row = element('article', undefined, 'list-row');
   row.dataset.search = `${job.title || ''} ${job.location || ''} ${job.employmentType || ''}`.toLowerCase();
   row.dataset.status = job.active ? 'active' : 'closed';
   const info = element('div'); info.append(element('strong', job.title));
   info.append(element('p', `${job.location} · ${job.employmentType} · ${job.active ? 'Active' : 'Closed'}`));
   const actions = element('div', undefined, 'list-actions');
   const edit = element('button', 'Edit', 'button secondary'); edit.type = 'button';
   edit.addEventListener('click', () => {
    const form = $('#jobForm');
    ['id', 'title', 'location', 'employmentType', 'description', 'email'].forEach(key => { form.elements[key].value = job[key] || ''; });
    form.elements.active.checked = Boolean(job.active);
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
   });
   actions.append(edit); addDeleteButton(actions, 'Delete', 'delete_job', job.id, () => $('#jobForm').reset());
   row.append(info, actions); jobs.append(row);
  });
  if (!jobsData.length) jobs.append(element('p', 'No vacancies listed yet. Add a role above when you are ready to hire.', 'empty-state'));
  applyFilter('galleryItems', 'gallerySearch', null, '');
  applyFilter('postItems', 'postSearch', 'postStatus', 'status');
  applyFilter('jobItems', 'jobSearch', 'jobStatus', 'status');
 }
 const tabInfo = {
  dashboard: ['Overview', 'Manage your website content and hiring activity.'],
  contacts: ['Contact details', 'Keep your company contact information accurate.'],
  gallery: ['Project gallery', 'Manage photos shown on your public website.'],
  blogs: ['Blog articles', 'Create, preview, and publish company articles.'],
  jobs: ['Careers & jobs', 'Manage public job vacancies and applications.'],
  enquiries: ['Enquiries', 'Review messages sent through the public website form.'],
  account: ['Admin account', 'Update your admin username and password.']
 };
 function activateTab(name) {
  document.querySelectorAll('[data-tab]').forEach(tab => tab.classList.toggle('active', tab.dataset.tab === name));
  document.querySelectorAll('.panel').forEach(panel => panel.classList.toggle('active', panel.id === 'tab-' + name));
  $('#pageTitle').textContent = tabInfo[name][0];
  $('#pageSubtitle').textContent = tabInfo[name][1];
 }
 document.querySelectorAll('[data-tab]').forEach(button => button.addEventListener('click', () => {
  activateTab(button.dataset.tab);
 }));
 document.querySelectorAll('[data-go]').forEach(button => button.addEventListener('click', () => activateTab(button.dataset.go)));
 ['gallerySearch', 'postSearch', 'postStatus', 'jobSearch', 'jobStatus'].forEach(id => {
  $('#' + id).addEventListener('input', () => {
   applyFilter('galleryItems', 'gallerySearch', null, '');
   applyFilter('postItems', 'postSearch', 'postStatus', 'status');
   applyFilter('jobItems', 'jobSearch', 'jobStatus', 'status');
  });
  $('#' + id).addEventListener('change', () => {
   applyFilter('galleryItems', 'gallerySearch', null, '');
   applyFilter('postItems', 'postSearch', 'postStatus', 'status');
   applyFilter('jobItems', 'jobSearch', 'jobStatus', 'status');
  });
 });
 ['postTitle', 'postDate', 'postExcerpt', 'postBody', 'postImage'].forEach(id => {
  $('#' + id).addEventListener(id === 'postImage' || id === 'postDate' ? 'change' : 'input', updatePostPreview);
 });
 let galleryPreviewUrl = '';
 $('#galleryImage').addEventListener('change', () => {
  const preview = $('#galleryUploadPreview'), file = $('#galleryImage').files[0];
  if (galleryPreviewUrl) URL.revokeObjectURL(galleryPreviewUrl);
  galleryPreviewUrl = '';
  if (file) {
   galleryPreviewUrl = URL.createObjectURL(file);
   preview.src = galleryPreviewUrl;
   preview.style.display = 'block';
  } else {
   preview.removeAttribute('src');
   preview.style.display = 'none';
  }
 });
 $('#exportButton').addEventListener('click', () => {
  if (!content) return;
  const blob = new Blob([JSON.stringify(content, null, 2)], { type: 'application/json' });
  const url = URL.createObjectURL(blob), link = document.createElement('a');
  link.href = url;
  link.download = 'jaraa-content-backup-' + new Date().toISOString().slice(0, 10) + '.json';
  link.click();
  URL.revokeObjectURL(url);
  notice('Content backup downloaded.');
 });
 function resetPostForm() {
  $('#postForm').reset();
  editingPostImage = '';
  $('#postDate').value = new Date().toISOString().slice(0, 10);
  updatePostPreview();
 }
 async function showAdmin(token) {
  csrf = token || csrf;
  $('#loginPanel').classList.add('hidden');
  $('#adminPanel').classList.remove('hidden');
  await getContent();
  if (!$('#postDate').value) $('#postDate').value = new Date().toISOString().slice(0, 10);
  updatePostPreview();
 }
 $('#loginForm').addEventListener('submit', async event => {
  event.preventDefault();
  try {
   const form = new FormData(event.currentTarget);
   const response = await fetch('api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'login', username: form.get('username'), password: form.get('password') }), credentials: 'same-origin' });
   const result = await response.json();
   if (!response.ok) throw new Error(result.error || 'Sign in failed.');
   await showAdmin(result.csrf);
  } catch (error) { notice(error.message, true, $('#loginNotice')); }
 });
 $('#settingsForm').addEventListener('submit', async event => {
  event.preventDefault();
  try {
   const values = Object.fromEntries(new FormData(event.currentTarget).entries());
   await request('save_settings', values); await getContent(); notice('Contact details saved.');
  } catch (error) { notice(error.message, true); }
 });
 $('#galleryForm').addEventListener('submit', async event => {
  event.preventDefault();
  const galleryForm = event.currentTarget;
  const fileCount = $('#galleryImage').files.length;
  try {
   const form = new FormData(galleryForm);
   const files = $('#galleryImage').files;
   await request('upload_gallery', { title: form.get('title') }, files);
   galleryForm.reset(); $('#galleryUploadPreview').style.display = 'none'; await getContent(); notice(fileCount === 1 ? 'Gallery picture uploaded.' : fileCount + ' gallery pictures uploaded.');
  } catch (error) { notice(error.message, true); }
 });
 $('#postForm').addEventListener('submit', async event => {
  event.preventDefault();
  try {
   const form = new FormData(event.currentTarget);
   const values = Object.fromEntries(form.entries());
   values.published = form.get('published') ? '1' : '0';
   const image = form.get('image');
   await request('save_post', values, image && image.size ? image : null);
   resetPostForm(); await getContent(); notice('Blog article saved.');
  } catch (error) { notice(error.message, true); }
 });
 $('#jobForm').addEventListener('submit', async event => {
  event.preventDefault();
  try {
   const form = new FormData(event.currentTarget);
   const values = Object.fromEntries(form.entries());
   values.active = form.get('active') ? '1' : '0';
   await request('save_job', values); event.currentTarget.reset(); await getContent(); notice('Vacancy saved.');
  } catch (error) { notice(error.message, true); }
 });
 $('#accountForm').addEventListener('submit', async event => {
  event.preventDefault();
  try {
   const values = Object.fromEntries(new FormData(event.currentTarget).entries());
   const result = await request('change_credentials', values);
   csrf = result.csrf;
   event.currentTarget.reset();
   notice('Admin account updated.');
  } catch (error) { notice(error.message, true); }
 });
 $('#resetPost').addEventListener('click', resetPostForm);
 $('#resetJob').addEventListener('click', () => $('#jobForm').reset());
 $('#logoutButton').addEventListener('click', async () => {
  try { await request('logout'); location.reload(); }
  catch (error) { notice(error.message, true); }
 });
 (async () => {
  try {
   const response = await fetch('api.php?action=state', { credentials: 'same-origin', cache: 'no-store' });
   const state = await response.json();
   if (state.loggedIn) await showAdmin(state.csrf);
  } catch (error) { notice(error.message, true, $('#loginNotice')); }
 })();
})();
</script>
</body>
</html>
