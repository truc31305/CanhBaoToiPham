<?php
include 'header.php';
function read_reports($file) {
    $rows = [];
    if (file_exists($file)) {
        $f = fopen($file, 'r');
        while (($data = fgetcsv($f)) !== false) {
            $rows[] = $data;
        }
        fclose($f);
    }
    return $rows;
}
$reports = read_reports('reports.csv');
?>
<main class="page-content">
  <div class="container" style="max-width: 1200px;">
    <h2>📋 Danh sách báo cáo tội phạm</h2>
    <p style="text-align: center; color: #4a5568; margin-bottom: 32px; font-size: 1.1rem;">
      Tổng cộng: <strong><?php echo count($reports); ?></strong> báo cáo
    </p>
    
    <?php if (count($reports) === 0): ?>
      <div style="text-align: center; padding: 60px 20px; background: rgba(255,255,255,0.8); border-radius: 16px; margin: 40px 0;">
        <div style="font-size: 4rem; margin-bottom: 16px;">📭</div>
        <h3 style="color: #2d3748; margin-bottom: 8px;">Chưa có báo cáo nào</h3>
        <p style="color: #4a5568;">Hãy là người đầu tiên báo cáo để bảo vệ cộng đồng!</p>
        <a href="report.php" style="display: inline-block; margin-top: 20px; background: linear-gradient(135deg, #000, #495057); color: #fff; padding: 12px 24px; border-radius: 25px; text-decoration: none; font-weight: 600; transition: background-color 0.3s ease;">🚨 Báo cáo ngay</a>
      </div>
    <?php else: ?>
    
    <div style="overflow-x: auto; background: rgba(255,255,255,0.95); border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
        <thead>
          <tr style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff;">
            <th style="padding: 16px 12px; text-align: left; font-weight: 600; border-radius: 8px 0 0 0;">⏰ Thời gian</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">👤 Họ tên</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">📱 SĐT</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">📧 Email</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">🚨 Loại sự cố</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">📍 Địa điểm</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">📅 Ngày</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">⏰ Giờ</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600;">📝 Mô tả</th>
            <th style="padding: 16px 12px; text-align: left; font-weight: 600; border-radius: 0 8px 0 0;">📎 File</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_reverse($reports) as $index => $r): ?>
          <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.3s ease;">
            <td style="padding: 12px; font-size: 0.9rem; color: #4a5568;"><?php echo $r[0] ?? ''; ?></td>
            <td style="padding: 12px; font-weight: 500; color: #2d3748;"><?php echo $r[1] ?? ''; ?></td>
            <td style="padding: 12px; color: #4a5568;"><?php echo $r[2] ?? ''; ?></td>
            <td style="padding: 12px; color: #4a5568;"><?php echo $r[3] ?? ''; ?></td>
            <td style="padding: 12px;">
              <span style="background: linear-gradient(135deg, #ff6b6b, #ee5a52); color: #fff; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 500;">
                <?php echo $r[4] ?? ''; ?>
              </span>
            </td>
            <td style="padding: 12px; color: #4a5568; max-width: 150px; word-wrap: break-word;"><?php echo $r[5] ?? ''; ?></td>
            <td style="padding: 12px; color: #4a5568;"><?php echo $r[6] ?? ''; ?></td>
            <td style="padding: 12px; color: #4a5568;"><?php echo $r[7] ?? ''; ?></td>
            <td style="padding: 12px; color: #4a5568; max-width: 200px; word-wrap: break-word;"><?php echo $r[8] ?? ''; ?></td>
            <td style="padding: 12px;">
              <?php if (!empty($r[9])): ?>
                <a href="<?php echo $r[9]; ?>" target="_blank" style="background: linear-gradient(135deg, #28a745, #20c997); color: #fff; padding: 6px 12px; border-radius: 16px; text-decoration: none; font-size: 0.8rem; font-weight: 500; transition: background-color 0.3s ease;">
                  📥 Tải về
                </a>
              <?php else: ?>
                <span style="color: #a0aec0; font-size: 0.8rem;">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    
    <div style="margin-top: 32px; padding: 24px; background: rgba(255,255,255,0.8); border-radius: 16px; text-align: center;">
      <h3 style="color: #2d3748; margin-bottom: 16px;">📊 Thống kê</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; padding: 20px; border-radius: 12px;">
          <div style="font-size: 2rem; font-weight: 700;"><?php echo count($reports); ?></div>
          <div style="font-size: 0.9rem; opacity: 0.9;">Tổng báo cáo</div>
        </div>
        <div style="background: linear-gradient(135deg, #48bb78, #38a169); color: #fff; padding: 20px; border-radius: 12px;">
          <div style="font-size: 2rem; font-weight: 700;"><?php echo count(array_filter($reports, function($r) { return !empty($r[9]); })); ?></div>
          <div style="font-size: 0.9rem; opacity: 0.9;">Có file đính kèm</div>
        </div>
        <div style="background: linear-gradient(135deg, #ff6b6b, #ee5a52); color: #fff; padding: 20px; border-radius: 12px;">
          <div style="font-size: 2rem; font-weight: 700;"><?php echo count(array_filter($reports, function($r) { return !empty($r[3]); })); ?></div>
          <div style="font-size: 0.9rem; opacity: 0.9;">Có email</div>
        </div>
      </div>
    </div>
    
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
      <a href="index.php" class="view-list">🏠 Về trang chủ</a> |
      <a href="report.php" class="view-list">🚨 Báo cáo mới</a>
    </div>
  </div>
</main>

<style>
@media (max-width: 768px) {
  .container {
    margin: 20px;
    padding: 20px;
  }
  
  table {
    font-size: 0.8rem;
  }
  
  th, td {
    padding: 8px 6px !important;
  }
}
</style>

<?php include 'footer.php'; ?> 