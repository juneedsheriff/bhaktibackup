<?php
include('./include/header.php');
error_reporting(1);

/* =============================
   PAGINATION CONFIG
============================= */
$records_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1,$page);
$offset = ($page-1)*$records_per_page;

/* =============================
   FILTER
============================= */
$god_id = isset($_GET['god_id']) ? (int)$_GET['god_id'] : null;

$where = " WHERE i.status='approved' ";
if($god_id){
    $where .= " AND i.god_id = $god_id ";
}

/* =============================
   COUNT TOTAL
============================= */
$count_sql = "SELECT COUNT(*) AS total FROM iconic i $where";
$count_res = mysqli_query($DatabaseCo->dbLink,$count_sql);
$count_row = mysqli_fetch_assoc($count_res);
$total_records = $count_row['total'];
$total_pages = ceil($total_records/$records_per_page);

/* =============================
   FETCH DATA
============================= */
$sql = "
SELECT i.*, 
c.city_name,
s.state_name
FROM iconic i
LEFT JOIN city c ON i.city=c.city_id
LEFT JOIN state s ON i.state=s.state_code AND i.country=s.country_code
$where
ORDER BY i.title ASC
LIMIT $offset,$records_per_page";

$result = mysqli_query($DatabaseCo->dbLink,$sql);
?>

<!-- =============================
     PAGE START
============================= -->

<div class="py-3 py-xl-5 bg-gradient">
<div class="container">
<div class="row">

<!-- =============================
     SIDEBAR FILTER
============================= -->
<aside class="col-xl-3 filters-col d-none d-xl-block">

<div class="sidebar-filters p-3 shadow">

<h4 class="fs-5 fw-semibold mb-3">Filter by Deity</h4>

<?php
$god_sql = "
SELECT DISTINCT g.god_name, g.index_id
FROM god g
INNER JOIN iconic i ON i.god_id = g.index_id
ORDER BY g.god_name ASC";

$god_res = mysqli_query($DatabaseCo->dbLink,$god_sql);
while($g = mysqli_fetch_assoc($god_res)){
?>

<div class="form-check mb-2">
<input class="form-check-input"
type="checkbox"
<?php if($god_id==$g['index_id']) echo "checked"; ?>
onclick="filterGod(<?php echo $g['index_id']; ?>)">
<label class="form-check-label">
<?php echo $g['god_name']; ?>
</label>
</div>

<?php } ?>

<a href="special.php" class="btn btn-outline-primary w-100 mt-3">
Clear Filter
</a>

</div>
</aside>

<!-- =============================
     LISTINGS
============================= -->
<div class="col-xl-9">

<h2 class="mb-4 text-primary">Special Temples</h2>

<div class="listings grid-view">

<?php
if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){

$photo = !empty($row['photos'])
? "app/uploads/iconic_temple/".$row['photos']
: "app/uploads/iconic/banner/".$row['banner'];
?>

<div class="listing">

<a href="special-details.php?id=<?php echo $row['index_id']; ?>">
<img src="<?php echo $photo; ?>"
onerror="this.src='assets/images/default-image.png'">
</a>

<div class="listing-details">

<a href="special-details.php?id=<?php echo $row['index_id']; ?>">
<div class="listing-title">
<?php
echo $row['title'];
echo $row['city_name'] ? ", ".$row['city_name'] : "";
echo $row['state_name'] ? ", ".$row['state_name'] : "";
?>
</div>
</a>

<div class="listing-rating">
<a href="special-details.php?id=<?php echo $row['index_id']; ?>">
Read more
</a>
</div>

</div>
</div>

<?php }} else { ?>

<p class="text-center">No temples found.</p>

<?php } ?>

</div>

<!-- =============================
     PAGINATION
============================= -->
<?php if($total_pages>1){ ?>

<nav class="custom-pagination mt-4">

<?php if($page>1){ ?>
<a class="page-numbers"
href="?page=<?php echo $page-1; ?>&god_id=<?php echo $god_id; ?>">
Previous
</a>
<?php } ?>

<?php for($i=1;$i<=$total_pages;$i++){ ?>
<a class="page-numbers <?php echo ($i==$page)?'current':''; ?>"
href="?page=<?php echo $i; ?>&god_id=<?php echo $god_id; ?>">
<?php echo $i; ?>
</a>
<?php } ?>

<?php if($page<$total_pages){ ?>
<a class="page-numbers"
href="?page=<?php echo $page+1; ?>&god_id=<?php echo $god_id; ?>">
Next
</a>
<?php } ?>

</nav>

<?php } ?>

</div>
</div>
</div>

<script>
function filterGod(id){
window.location.href="special.php?god_id="+id;
}
</script>

<?php include('./include/footer.php'); ?>
