<?php
include('include-config.php');
$pageTitle = 'Chef Dashboard - Quick Menu Wizard';
?>
<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact layout-menu-collapsed"
  dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<?php include('include-header.php'); ?>

<body>
  <section class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

      <!-- Sidebar -->
      <?php include('include-cg-sidebar.php'); ?>

      <!-- Page container (THIS is what puts content to the RIGHT of sidebar) -->
      <main class="layout-page">

        <!-- Navbar -->
        <?php include('include-cg-navbar.php'); ?>

        <!-- Content -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">

            <!-- ✅ PUT YOUR WIZARD CARD / FORM HERE -->
             <div class="card">
                <div class="card-header">
                  <h3 class="fw-semibold">Quick Create Party Menu</h3>
                  <div class="small text-muted">Answer a few questions — we’ll build courses, dishes, and pricing automatically. You can always update it via Edit Party Menu option within Manage Party Menus section</div>
                </div>
            
                <div class="card-body">
                      <div class="col-lg-3 col-sm-12 mb-3">
                        <label class="form-label">Chef</label>
                        <select class="select2 form-select" id="chefID" name="chefID" required>
                            <option value="" selected disabled hidden></option>
                             <?php  $chefSql = $mysqli->query("SELECT * FROM ppl_chef WHERE chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1 ORDER BY chefFirstName");
                                        while($chefRow = mysqli_fetch_array($chefSql)) {
                                        $chefID           = trim($chefRow['chefID']);
                                        $chefUniqueID     = trim($chefRow['chefUniqueID']);
                                        $chefUsername     = trim($chefRow['chefUsername']);
                                        $chefUsername     = trim($chefRow['chefEmail']); 
                                        $chefFirstName    = trim($chefRow['chefFirstName']); 
                                        $chefLastName     = trim($chefRow['chefLastName']);  ?>  
                    <option value="<?php echo $chefID; ?>" <?php if($chefID == $chefIDVal) { echo "Selected"; } ?>><?php echo $chefFirstName; ?> <?php echo $chefLastName; ?></option>
                    <?php } ?>
                        </select>
                    </div>
                  <div class="row g-3">
                    <div class="col-lg-6">
                      <label class="form-label">Menu name</label>
                      <input id="menuName" class="form-control" placeholder="e.g., Modern Italian Dinner Party">
                    </div>
            
                    <div class="col-lg-3">
                      <label class="form-label">Cuisine</label>
                      <select id="cuisineId" class="form-select">
                        <option value="">Select</option>
                        <?php
                          $cSql = $mysqli->query("SELECT cuisinesID, cuisinesName FROM sm_cuisines WHERE cuisinesFlag=1");
                          while($r = mysqli_fetch_assoc($cSql)) {
                            echo '<option value="'.$r['cuisinesID'].'">'.htmlspecialchars($r['cuisinesName']).'</option>';
                          }
                        ?>
                      </select>
                    </div>
            
                    <div class="col-lg-3">
                      <label class="form-label">Duration (minutes)</label>
                      <input id="duration" type="number" class="form-control" value="180">
                    </div>
            
                    <div class="col-lg-4">
                      <label class="form-label">Total per person (customer pays) incl. 15% platform fee</label>
                      <input id="totalPerPerson" type="number" class="form-control" placeholder="e.g., 100">
                    </div>
            
                    <div class="col-lg-4">
                      <label class="form-label">Minimum spend for this menu ($)</label>
                      <input id="minimumSpend" type="number" class="form-control" placeholder="e.g., 450">
                      <div class="small text-muted">Minimum amount you’re willing to accept for this menu.</div>
                    </div>
                    <div class="col-lg-4">
                      <label class="form-label">Cooking assistant required from (guests)</label>
                      <input id="waitFrom" type="number" class="form-control" value="8">
                        <div class="small text-muted">Enter the minimum number of guests after which a cooking assistant is required.
    Example: If set to 8, assistant charges apply only when guests are 12 or more.</div>
                    </div>
            
                    <div class="col-lg-4">
                      <label class="form-label">Cooking assistant charge ($)</label>
                      <input id="waitCharge" type="number" class="form-control" value="80">
                        <div class="small text-muted">Additional charge for the cooking assistant. This is added to the booking total
    when the guest count reaches the threshold above.</div>
                    </div>
                  </div>
            
                  <hr class="my-4">
            
                  <label class="form-label">Courses & dishes</label>
                  <div class="small text-muted mb-2">Add courses (Appetizer / Entree / Dessert). Add dishes under each course.</div>
            
                  <div id="coursesWrap"></div>
            
                  <button type="button" class="btn btn-outline-secondary mt-2" id="addCourseBtn">+ Add Course</button>
                  
                  <hr class="my-4">

                <div class="card border">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                      <h5 class="mb-0">Live Price Preview</h5>
                      <div class="small text-muted">
                        Based on “Total per person (customer pays) incl. 15% platform fee”. Whole numbers only.
                      </div>
                    </div>
                    <span class="badge bg-label-primary">Auto</span>
                  </div>
                
                  <div class="card-body">
                    <div class="row g-3">
                      <div class="col-lg-4">
                        <div class="small text-muted">Total per person (customer pays)</div>
                        <div class="fs-3 fw-semibold" id="pvTotal">$0</div>
                      </div>
                
                      <div class="col-lg-8">
                        <div class="row g-2">
                          <div class="col-md-3">
                            <div class="small text-muted">Service</div>
                            <div class="fw-semibold" id="pvSvc">$0</div>
                          </div>
                          <div class="col-md-3">
                            <div class="small text-muted">Appetizer</div>
                            <div class="fw-semibold" id="pvApp">$0</div>
                          </div>
                          <div class="col-md-3">
                            <div class="small text-muted">Dessert</div>
                            <div class="fw-semibold" id="pvDes">$0</div>
                          </div>
                          <div class="col-md-3">
                            <div class="small text-muted">Entree</div>
                            <div class="fw-semibold" id="pvEnt">$0</div>
                          </div>
                        </div>
                
                        <div class="row g-2 mt-2">
                          <div class="col-md-3">
                            <div class="small text-muted">Extra bucket</div>
                            <div class="fw-semibold" id="pvExtra">$0</div>
                          </div>
                          <div class="col-md-9">
                            <div class="small text-muted">Bucket % (after extra courses)</div>
                            <div class="fw-semibold" id="pvPct">Svc 30% • App 10% • Des 10% • Ent 50% • Extra 0%</div>
                          </div>
                        </div>
                      </div>
                    </div>
                
                    <hr class="my-3">
                
                    <div class="row g-3">
                      <div class="col-lg-4">
                        <div class="small text-muted">Per-person prices</div>
                        <ul class="mb-0 small">
                          <li>App price for each dish: <b id="pvAppDish">$0</b></li>
                          <li>Dessert price for each  dish: <b id="pvDesDish">$0</b></li>
                          <li>Entree price for each dish: <b id="pvEntDish">$0</b></li>
                          <li>Extra price for each dish: <b id="pvExtraDish">$0</b></li>
                        </ul>
                        <div class="small text-muted mt-2" id="pvNotes"></div>
                      </div>
                
                      <div class="col-lg-8">
                        <div class="small text-muted mb-2">What will be saved for each course</div>
                        <div class="table-responsive">
                          <table class="table table-sm align-middle mb-0">
                            <thead>
                              <tr>
                                <th>Course</th>
                                <th>Bucket</th>
                                <th># Dishes</th>
                                <th>Dish $ each</th>
                              </tr>
                            </thead>
                            <tbody id="pvCourseRows">
                              <tr><td colspan="4" class="text-muted">Add courses and dishes to see breakdown.</td></tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                
                  </div>
                </div>
            
                  <hr class="my-4">
            
                  <label class="form-label">Menu images</label>
                  <input id="imgUpload" type="file" class="form-control" multiple accept="image/*">
                  <div class="small text-muted mt-1">Images are saved immediately when selected. Upload upto 5 images.</div>
                  <div id="imgStatus" class="small mt-2 text-muted"></div>
            
                  <div class="mt-4 d-flex justify-content-end gap-2">
                    <div id="msg" class="me-auto small text-muted"></div>
                    <button class="btn btn-dark" id="createBtn" type="button">Create Menu</button>
                  </div>
                </div>
              </div>

          </div>

          <!-- Footer -->
          <?php include('include-footer.php'); ?>
        </div>

      </main>
    </div>
  </section>


  <!-- OR paste your script tags here if you don’t have include-scripts.php -->
  <script src="../assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../assets/vendor/libs/popper/popper.js"></script>
  <script src="../assets/vendor/js/bootstrap.js"></script>
  <script src="../assets/vendor/js/menu.js"></script>
  <script src="../js/main.js"></script>
  



<script>
(function(){
  const coursesWrap = document.getElementById('coursesWrap');
  const msg = document.getElementById('msg');
  const imgStatus = document.getElementById('imgStatus');

  let uploadedImages = []; // filenames returned by server

  function courseTemplate(idx){
    return `
      <div class="card mt-3" data-course-index="${idx}">
        <div class="card-body">
          <div class="row g-2 align-items-end">
            <div class="col-lg-3">
              <label class="form-label">Course name</label>
              <input class="form-control courseName" placeholder="e.g., Appetizers">
            </div>
            <div class="col-lg-2">
              <label class="form-label">Course bucket</label>
              <select class="form-select courseBucket">
              <option value="appetizer">Appetizer</option>
              <option value="entree">Entree</option>
              <option value="dessert">Dessert</option>
              <option value="extra">Extra course</option>
              <option value="other">Other (0% by default)</option>
            </select>
            </div>
            <div class="col-lg-2">
              <label class="form-label">Minimum number of dishes to be picked </label>
              <input type="number" min="1" value="1" class="form-control courseMinPick">
              
            </div>
            <div class="col-lg-2">
              <label class="form-label">Mandatory/Optional</label>
              <select class="form-select courseType">
                <option value="Mandatory">Mandatory</option>
                <option value="Optional">Optional</option>
              </select>
            </div>
            <div class="col-lg-1">
              <button type="button" class="btn btn-outline-danger w-100 removeCourse">Remove</button>
            </div>
          </div>

          <div class="mt-3">
            <label class="form-label">Dishes (one per line)</label>
            <textarea class="form-control courseDishes" rows="4" placeholder="Bruschetta&#10;Caprese skewers"></textarea>
            <div class="small text-muted mt-1">We’ll split the bucket price evenly across dishes in this course.</div>
          </div>
        </div>
      </div>
    `;
  }

function addCourse(){
  const idx = document.querySelectorAll('[data-course-index]').length + 1;
  const div = document.createElement('div');
  div.innerHTML = courseTemplate(idx);
  coursesWrap.appendChild(div);

  // default bucket for courses beyond the initial 3
  const card = div.querySelector('.card');
  if (idx > 3) {
    card.querySelector('.courseBucket').value = 'extra';
    card.querySelector('.courseType').value = 'Optional';
  }
}

  document.getElementById('addCourseBtn').addEventListener('click', addCourse);
  coursesWrap.addEventListener('click', (e) => {
    if(e.target.classList.contains('removeCourse')){
      e.target.closest('.card').remove();
    }
  });

  // Add default 3 courses
  addCourse(); addCourse(); addCourse();
  const cards = coursesWrap.querySelectorAll('.card');
  if(cards[0]) { cards[0].querySelector('.courseName').value = "Appetizers"; cards[0].querySelector('.courseBucket').value="appetizer"; }
  if(cards[1]) { cards[1].querySelector('.courseName').value = "Entrees"; cards[1].querySelector('.courseBucket').value="entree"; }
  if(cards[2]) { cards[2].querySelector('.courseName').value = "Desserts"; cards[2].querySelector('.courseBucket').value="dessert"; }

  // Upload images immediately
  document.getElementById('imgUpload').addEventListener('change', async (e) => {
  const files = Array.from(e.target.files || []);
  if(!files.length) return;

  imgStatus.textContent = "Uploading images...";

  for (const f of files) {
    // quick guardrails (phones upload huge files)
    const maxMB = 8;
    const sizeMB = f.size / (1024*1024);
    if (sizeMB > maxMB) {
      imgStatus.textContent = `❌ "${f.name}" is ${sizeMB.toFixed(1)}MB. Please upload under ${maxMB}MB.`;
      return;
    }

    const fd = new FormData();
    fd.append('image', f);

    let res, text, j;
    try {
      res = await fetch('cg-party-menu-upload-image.php', { method:'POST', body: fd });
      text = await res.text();               // read raw response first
      try { j = JSON.parse(text); } catch(_) { j = null; }
    } catch (err) {
      imgStatus.textContent = "❌ Upload failed (network). Try again.";
      console.error(err);
      return;
    }

    if (!res.ok || !j || !j.ok) {
      // show actual server error
      const reason = (j && (j.error || j.message)) ? (j.error || j.message) : text?.slice(0, 180);
      imgStatus.textContent = `❌ Upload failed: ${reason || ("HTTP " + res.status)}`;
      console.error({ status: res.status, text, j });
      return;
    }

    uploadedImages.push(j.filename);
  }

  imgStatus.textContent = `✅ Uploaded ${uploadedImages.length} image(s).`;
});
  // Create menu
  document.getElementById('createBtn').addEventListener('click', async () => {
    msg.textContent = "Creating menu...";
    const menuName = document.getElementById('menuName').value.trim();
    const cuisineId = document.getElementById('cuisineId').value;
    const duration = document.getElementById('duration').value;
    const total = parseFloat(document.getElementById('totalPerPerson').value || 0);
    const waitFrom = parseInt(document.getElementById('waitFrom').value || 0, 10);
    const waitCharge = parseFloat(document.getElementById('waitCharge').value || 0);
    const minimumSpend = parseFloat(document.getElementById('minimumSpend').value || 0);
    
    
        if(!menuName || !cuisineId || !total || minimumSpend <= 0){
          msg.textContent = "Please fill menu name, cuisine, total per person, and minimum spend.";
          return;
        }

    const courseCards = Array.from(document.querySelectorAll('#coursesWrap .card'));
    const courses = courseCards.map(c => {
      const name = c.querySelector('.courseName').value.trim();
      const bucket = c.querySelector('.courseBucket').value;
      const type = c.querySelector('.courseType').value;
      const dishes = (c.querySelector('.courseDishes').value || "")
        .split('\n').map(x=>x.trim()).filter(Boolean);
      const minPick = parseInt(c.querySelector('.courseMinPick').value || '1', 10);
    return { name, bucket, type, minPick, dishes };
    }).filter(c => c.name && c.dishes.length);

    if(courses.length < 2){
      msg.textContent = "Please add at least 2 courses with dishes.";
      return;
    }

    const hasEntreeDish = courses.some(c => c.bucket === 'entree' && c.dishes.length);
    if(!hasEntreeDish){
      msg.textContent = "Please add at least 1 Entree dish (Entree bucket funds most pricing).";
      return;
    }
// Keep only first 5 images (your system looks like it uses up to 5)
const images = uploadedImages.slice(0, 5);
const chefID = document.getElementById('chefID').value;

const payload = {
  chefID,
  menuName,
  cuisineId,
  duration,
  totalPerPersonInclFee: total,
  minimumSpend,
  waitFrom,
  waitCharge,
  images,
  courses
};
    const res = await fetch('adm-party-menu-create-from-wizard.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json', 'Accept':'application/json'},
      body: JSON.stringify(payload)
    });

    const text = await res.text();
    let j=null; try { j=JSON.parse(text); } catch(e) {}
    if(!res.ok || !j?.ok){
      console.error({resStatus:res.status, text, j});
      msg.textContent = "Create failed. Check console.";
      return;
    }

    msg.textContent = "Created. Redirecting…";
   window.location.href = 'adm-manage-party-menu.php?new=' + encodeURIComponent(j.partymenuUniqueID);
  });

function money(n){ return '$' + (Number(n||0).toFixed(0)); }

// Read current courses from UI
// Read current courses from UI (now includes minPick)
function readCoursesFromUI(){
  const courseCards = Array.from(document.querySelectorAll('#coursesWrap .card'));
  return courseCards.map((c, idx) => {
    const name = c.querySelector('.courseName')?.value?.trim() || '';
    const bucket = c.querySelector('.courseBucket')?.value || 'other';
    const dishes = (c.querySelector('.courseDishes')?.value || '')
      .split('\n').map(x=>x.trim()).filter(Boolean);
    // read the min pick input (defaults to 1)
    const minPickRaw = c.querySelector('.courseMinPick')?.value;
    const minPick = Math.max(1, parseInt(minPickRaw||'1', 10) || 1);
    return { idx, name, bucket, dishes, minPick };
  }).filter(c => c.name); // allow empty dishes (we’ll show warnings)
}

// Main preview calc using weightage model (matches PHP behavior)
function calcPreview(totalInclFee, courses){
  const total = Math.round(Number(totalInclFee||0));

  // Service charge stays 30% (ceil), rest is foodBudget
  const serviceCharge = Math.ceil(total * 0.30);
  let foodBudget = total - serviceCharge;
  if (foodBudget < 0) foodBudget = 0;

  // base weights (Option A)
  const BASE = { appetizer:15, dessert:10, entree:50, extra:10, other:0 };

  // Build course meta and total weight (weight = baseWeight * minPick)
  const meta = courses.map((c, i) => {
    const baseW = BASE[c.bucket] ?? 0;
    const minPick = Math.max(1, Number(c.minPick || 1));
    return { idx: i, bucket: c.bucket, minPick, weight: baseW * minPick };
  });

  let sumW = meta.reduce((s,m)=> s + (m.weight||0), 0);

  // Edge case: if all weights zero, give 1 weight to first entree or first course
  if (sumW <= 0) {
    let absorbIdx = meta.find(m => m.bucket === 'entree')?.idx ?? (meta[0]?.idx ?? null);
    meta.forEach(m => m.weight = (m.idx === absorbIdx) ? 1 : 0);
    sumW = 1;
  }

  // allocate (floor), remainder to entree (or last)
  const alloc = {};
  let sumAlloc = 0;
  meta.forEach(m => {
    const a = Math.floor(foodBudget * (m.weight / sumW));
    alloc[m.idx] = Math.max(0, a);
    sumAlloc += alloc[m.idx];
  });
  let remainder = foodBudget - sumAlloc;

  // pick absorber: first entree else last course
  let absorbIdx = meta.find(m => m.bucket === 'entree')?.idx;
  if (absorbIdx === undefined) absorbIdx = meta.length ? meta[meta.length-1].idx : null;
  if (absorbIdx !== null) alloc[absorbIdx] = (alloc[absorbIdx]||0) + remainder;

  // compute per-course dish price based on MIN PICK (rounded whole dollars)
  const courseDishPrice = {};
  meta.forEach(m => {
    const courseAlloc = alloc[m.idx] || 0;
    const p = m.minPick > 0 ? Math.round(courseAlloc / m.minPick) : 0;
    courseDishPrice[m.idx] = Math.max(0, p);
  });

  // bucket totals aggregated (useful for top row)
  const bucketTotals = { serviceCharge, appetizer:0, dessert:0, entree:0, extra:0, other:0 };
  meta.forEach(m => {
    const a = alloc[m.idx] || 0;
    if (m.bucket in bucketTotals) bucketTotals[m.bucket] += a;
    else bucketTotals.other += a;
  });

  // For per-dish bucket summary (show one representative per-dish price for bucket)
  // compute totalMinPick per bucket, bucketPerDish = round(bucketTotal / totalMinPick)
  const bucketMinPick = { appetizer:0, dessert:0, entree:0, extra:0, other:0 };
  meta.forEach(m => {
    if (m.bucket in bucketMinPick) bucketMinPick[m.bucket] += m.minPick;
    else bucketMinPick.other += m.minPick;
  });
  const bucketPerDish = {};
  ['appetizer','dessert','entree','extra','other'].forEach(b=>{
    const tot = bucketTotals[b] || 0;
    const picks = bucketMinPick[b] || 0;
    bucketPerDish[b] = picks > 0 ? Math.round(tot / picks) : 0;
  });

  // Course rows for preview table (dishes count and per-dish price)
  const courseRows = courses.map((c, i) => {
    return {
      name: c.name,
      bucket: c.bucket,
      dishes: (c.dishes||[]).length,
      minPick: (c.minPick || 1),
      perDish: courseDishPrice[i] || 0,
      courseAlloc: alloc[i] || 0
    };
  });

  // compute percentages for display (based on bucketTotals vs total)
  const pct = {};
  ['service','app','des','ent','extra'].forEach(k=> pct[k] = 0);
  pct.svcPct = Math.round((serviceCharge/Math.max(1,total))*100);
  pct.appPct = Math.round(((bucketTotals.appetizer||0)/Math.max(1,total))*100);
  pct.desPct = Math.round(((bucketTotals.dessert||0)/Math.max(1,total))*100);
  pct.entPct = Math.round(((bucketTotals.entree||0)/Math.max(1,total))*100);
  pct.extraPct = Math.round(((bucketTotals.extra||0)/Math.max(1,total))*100);

  return {
    total,
    serviceCharge,
    bucketTotals,
    bucketPerDish,
    courseDishPrice,
    courseRows,
    pct,
    notes: []
  };
}


function setText(id, value){
  const el = document.getElementById(id);
  if(el) el.textContent = value;
}

// Render preview UI (uses calcPreview above)
function renderPreview(){
  const total = parseFloat(document.getElementById('totalPerPerson')?.value || 0);
  const courses = readCoursesFromUI();
  const pv = calcPreview(total, courses);

  // totals
  setText('pvTotal', money(pv.total));

  // buckets (top row)
  setText('pvSvc',   money(pv.serviceCharge));
  setText('pvApp',   money(pv.bucketTotals.appetizer || 0));
  setText('pvDes',   money(pv.bucketTotals.dessert || 0));
  setText('pvEnt',   money(pv.bucketTotals.entree || 0));
  setText('pvExtra', money(pv.bucketTotals.extra || 0));

  // percents display (use pv.pct)
  setText('pvPct', `Svc ${pv.pct.svcPct}% • App ${pv.pct.appPct}% • Des ${pv.pct.desPct}% • Ent ${pv.pct.entPct}% • Extra ${pv.pct.extraPct}%`);

  // per-dish summary left column: use bucketPerDish (represents per "pick")
  setText('pvAppDish',   money(pv.bucketPerDish.appetizer || 0));
  setText('pvDesDish',   money(pv.bucketPerDish.dessert || 0));
  setText('pvEntDish',   money(pv.bucketPerDish.entree || 0));
  setText('pvExtraDish', money(pv.bucketPerDish.extra || 0));

  // notes
  const notes = [];
  if (pv.total <= 0) notes.push('Enter a total per person to see pricing.');
  if (!courses.length) notes.push('Add courses to see breakdown.');
  setText('pvNotes', notes.length ? ('• ' + notes.join(' • ')) : '');

  // per-course rows table
  const tbody = document.getElementById('pvCourseRows');
  if(!tbody) return;

  if(!pv.courseRows || !pv.courseRows.length){
    tbody.innerHTML = `<tr><td colspan="4" class="text-muted">Add courses and dishes to see breakdown.</td></tr>`;
    return;
  }

  tbody.innerHTML = pv.courseRows.map(r => {
    const pretty = (r.bucket || 'other');
    const label = pretty.charAt(0).toUpperCase() + pretty.slice(1);
    return `
      <tr>
        <td>${escapeHtml(r.name)}</td>
        <td><span class="badge bg-label-secondary">${label}</span></td>
        <td>${r.dishes} (min ${r.minPick})</td>
        <td>${money(r.perDish)}</td>
      </tr>
    `;
  }).join('');
}


// small helper to avoid HTML injection in the preview table
function escapeHtml(str){
  return String(str||'')
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'","&#039;");
}

// Debounce updates (prevents lag while typing)
let pvT = null;
function schedulePreview(){
  clearTimeout(pvT);
  pvT = setTimeout(renderPreview, 120);
}

// Hook events so preview updates live
document.getElementById('totalPerPerson')?.addEventListener('input', schedulePreview);
document.getElementById('coursesWrap')?.addEventListener('input', schedulePreview);
document.getElementById('coursesWrap')?.addEventListener('change', schedulePreview);
document.getElementById('addCourseBtn')?.addEventListener('click', () => setTimeout(renderPreview, 50));

// run once on load
setTimeout(renderPreview, 50);


})();
</script>

</body>
</html>


