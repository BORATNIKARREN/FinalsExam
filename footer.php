    <div class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
</div><!-- end main-content -->
</div><!-- end d-flex -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
function toggleDropdown() {
    document.getElementById('dropdownMenu').classList.toggle('show');
}
document.addEventListener('click', function(e) {
    if (!document.getElementById('userDropdown').contains(e.target)) {
        document.getElementById('dropdownMenu')?.classList.remove('show');
    }
});
</script>
