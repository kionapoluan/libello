        </div><!-- end konten-inner -->
    </div><!-- end konten col -->
</div><!-- end row -->
</div><!-- end container-fluid -->

<style>
.site-footer {
    background:
        repeating-linear-gradient(90deg, rgba(0,0,0,.06) 0 2px, transparent 2px 9px),
        linear-gradient(90deg, #3a2618, #5c3d28);
    color: #ead9b8; padding: 16px 24px; text-align: center;
    border-top: 3px solid #b0803f; font-size: .85rem; letter-spacing: .3px;
}
.site-footer .quote { font-family: 'Caveat', cursive; font-size: 1.15rem; color: #ffd58a; margin-bottom: 2px; }
.site-footer strong { color: #c9a876; }
.site-footer a { color: #c9a876; text-decoration: none; margin: 0 6px; }
.site-footer a:hover { color: #f6ecd8; text-decoration: underline; }
</style>

<footer class="site-footer">
    <div class="quote">“Sebuah ruangan tanpa buku seperti tubuh tanpa jiwa.” — Cicero</div>
    &copy; <?= date('Y') ?> &nbsp;|&nbsp; Library System &mdash; Powered by <strong>Libello Team</strong>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.datepicker').forEach(function (input) {
        if (input.tagName === 'INPUT' && input.type === 'text') {
            input.setAttribute('type', 'date');
        }
    });
});
</script>
</body>
</html>
