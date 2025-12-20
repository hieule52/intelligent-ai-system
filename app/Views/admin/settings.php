<div class="card-soft p-4">
  <h4 class="mb-3">⚙️ Cài đặt</h4>

  <form id="frmSetting" class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Giá VIP</label>
      <input class="form-control" name="vip_price" value="5000">
    </div>
    <div class="col-md-6">
      <label class="form-label">Số tài khoản nhận</label>
      <input class="form-control" name="bank_acc" value="0328821260">
    </div>

    <div class="col-12">
      <label class="form-label">VIP Secret</label>
      <input class="form-control" name="vip_secret" placeholder="lưu vào .env / config">
      <div class="form-text">Khuyến nghị lưu vào ENV thay vì hardcode.</div>
    </div>

    <div class="col-12">
      <button class="btn btn-primary" type="submit">Lưu</button>
    </div>
  </form>
</div>

<script>
document.getElementById('frmSetting')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const res = await fetch('/admin/settings/save', { method:'POST', body: fd });
  const j = await res.json().catch(()=>({ok:false}));
  alert(j.ok ? "Đã lưu!" : (j.message || "Lỗi lưu"));
});
</script>
