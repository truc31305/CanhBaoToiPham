<?php
include 'header.php';
require_once 'models/Report.php';

$report = new Report();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter
$filter_type = $_GET['type'] ?? '';
$filter_status = $_GET['status'] ?? '';

// Get reports with filters
$reports = $report->getAllWithFilters($limit, $offset, $filter_type, $filter_status);

// Get stats with filters
$stats = $report->getStatsWithFilters($filter_type, $filter_status);
$total_reports = $stats['total_reports'] ?? 0;
$total_pages = ceil($total_reports / $limit);
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;600;700&display=swap');

.reports-hero {
  background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
  min-height: 250px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  margin-bottom: 40px;
}

.reports-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('assets/images/report_hero.png') center/cover;
  opacity: 0.3;
  z-index: 1;
}

.reports-hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #ffffff;
  max-width: 800px;
  padding: 0 24px;
}

.reports-hero-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 900;
  margin-bottom: 16px;
  text-shadow: 0 4px 20px rgba(0,0,0,0.5);
}

.reports-hero-content p {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  font-weight: 300;
  opacity: 0.9;
  line-height: 1.6;
}

.reports-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.stat-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 24px;
  text-align: center;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.stat-card h3 {
  font-family: 'Inter', sans-serif;
  font-size: 2rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 8px;
}

.stat-card p {
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  color: #666666;
  margin: 0;
}

.filters {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 32px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.filters h3 {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  font-weight: 600;
  color: #000000;
  margin-bottom: 16px;
}

.filter-row {
  display: grid;
  grid-template-columns: 1fr 1fr auto;
  gap: 16px;
  align-items: end;
}

.filter-group {
  display: flex;
  flex-direction: column;
}

.filter-group label {
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  font-weight: 500;
  color: #000000;
  margin-bottom: 8px;
}

.filter-group select {
  padding: 10px 12px;
  border: 1px solid #e5e5e5;
  border-radius: 8px;
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  background: #ffffff;
}

.filter-btn {
  background: #000000;
  color: #ffffff;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  font-family: 'Inter', sans-serif;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
}

.filter-btn:hover {
  background: #333333;
}

.reports-table {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  margin-bottom: 32px;
}

.table-header {
  background: #f8f9fa;
  padding: 16px 24px;
  border-bottom: 1px solid #e5e5e5;
}

.table-header h3 {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  font-weight: 600;
  color: #000000;
  margin: 0;
}

.table-container {
  overflow-x: auto;
  max-width: 100%;
}

table {
  width: 100%;
  min-width: 1200px;
  border-collapse: collapse;
}

th, td {
  padding: 12px 16px;
  text-align: left;
  border-bottom: 1px solid #e5e5e5;
  white-space: nowrap;
}

th {
  background: #f8f9fa;
  font-family: 'Inter', sans-serif;
  font-size: 0.85rem;
  font-weight: 600;
  color: #000000;
  position: sticky;
  top: 0;
  z-index: 10;
}

th {
  background: #f8f9fa;
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  color: #000000;
}

td {
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  color: #333333;
}

.status-badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 500;
  text-transform: uppercase;
}

.status-pending {
  background: #fff3cd;
  color: #856404;
}

.status-reviewing {
  background: #cce5ff;
  color: #004085;
}

.status-investigating {
  background: #d4edda;
  color: #155724;
}

.status-resolved {
  background: #d1ecf1;
  color: #0c5460;
}

.status-closed {
  background: #f8d7da;
  color: #721c24;
}

.priority-badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 0.7rem;
  font-weight: 600;
  text-transform: uppercase;
}

.priority-low {
  background: #e9ecef;
  color: #6c757d;
}

.priority-medium {
  background: #fff3cd;
  color: #856404;
}

.priority-high {
  background: #f8d7da;
  color: #721c24;
}

.priority-urgent {
  background: #dc3545;
  color: #ffffff;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
  margin-top: 32px;
}

.pagination a, .pagination span {
  padding: 8px 16px;
  border: 1px solid #e5e5e5;
  border-radius: 8px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  color: #000000;
  transition: all 0.3s ease;
}

.pagination a:hover {
  background: #000000;
  color: #ffffff;
  border-color: #000000;
}

.pagination .current {
  background: #000000;
  color: #ffffff;
  border-color: #000000;
}

.empty-state {
  text-align: center;
  padding: 60px 24px;
  color: #666666;
}

.empty-state h3 {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 8px;
}

.empty-state p {
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  margin: 0;
}

@media (max-width: 768px) {
  .filter-row {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .table-container {
    font-size: 0.75rem;
  }
  
  th, td {
    padding: 8px 12px;
    font-size: 0.75rem;
  }
  
  table {
    min-width: 1000px;
  }
  
  .reports-container {
    padding: 0 12px;
  }
}
</style>

<main class="page-content">
  <section class="reports-hero">
    <div class="reports-hero-content">
      <h1>📋 Danh Sách Báo Cáo Tội Phạm</h1>
      <p>Quản lý và theo dõi các báo cáo về tội phạm</p>
    </div>
  </section>
  
  <div class="reports-container">
         <!-- Statistics -->
     <div class="stats-grid">
       <div class="stat-card">
         <h3><?php echo isset($stats['total_reports']) ? $stats['total_reports'] : 0; ?></h3>
         <p>Tổng số báo cáo</p>
       </div>
       <div class="stat-card">
         <h3><?php echo isset($stats['pending_reports']) ? $stats['pending_reports'] : 0; ?></h3>
         <p>Chờ xử lý</p>
       </div>
       <div class="stat-card">
         <h3><?php echo isset($stats['investigating_reports']) ? $stats['investigating_reports'] : 0; ?></h3>
         <p>Đang điều tra</p>
       </div>
       <div class="stat-card">
         <h3><?php echo isset($stats['resolved_reports']) ? $stats['resolved_reports'] : 0; ?></h3>
         <p>Đã giải quyết</p>
       </div>
     </div>
    
    <!-- Filters -->
    <div class="filters">
      <h3>🔍 Bộ lọc</h3>
      <?php if (!empty($filter_type) || !empty($filter_status)): ?>
        <div style="background: #e3f2fd; border: 1px solid #2196f3; border-radius: 8px; padding: 12px; margin-bottom: 16px; font-family: 'Inter', sans-serif; font-size: 0.9rem;">
          <strong>Bộ lọc đang áp dụng:</strong>
          <?php 
          $active_filters = [];
          if (!empty($filter_type)) $active_filters[] = "Loại sự cố hoặc tội danh: " . htmlspecialchars($filter_type);
          if (!empty($filter_status)) {
            $status_labels = [
              'pending' => 'Chờ xử lý',
              'reviewing' => 'Đang xem xét',
              'investigating' => 'Đang điều tra',
              'resolved' => 'Đã giải quyết',
              'closed' => 'Đã đóng'
            ];
            $active_filters[] = "Trạng thái: " . ($status_labels[$filter_status] ?? $filter_status);
          }
          echo implode(', ', $active_filters);
          ?>
        </div>
      <?php endif; ?>
      <form method="GET" class="filter-row">
        <div class="filter-group">
          <label>Loại sự cố hoặc tội danh</label>
          <select name="type">
            <option value="">Tất cả</option>
            <optgroup label="🦹 Tội phạm về tài sản">
              <option value="Trộm cắp" <?php echo $filter_type === 'Trộm cắp' ? 'selected' : ''; ?>>Trộm cắp</option>
              <option value="Cướp giật" <?php echo $filter_type === 'Cướp giật' ? 'selected' : ''; ?>>Cướp giật</option>
              <option value="Cướp giật chiếm đoạt tài sản" <?php echo $filter_type === 'Cướp giật chiếm đoạt tài sản' ? 'selected' : ''; ?>>Cướp giật chiếm đoạt tài sản</option>
              <option value="Lừa đảo" <?php echo $filter_type === 'Lừa đảo' ? 'selected' : ''; ?>>Lừa đảo</option>
              <option value="Phá hoại tài sản" <?php echo $filter_type === 'Phá hoại tài sản' ? 'selected' : ''; ?>>Phá hoại tài sản</option>
            </optgroup>
            <optgroup label="👊 Tội phạm về con người">
              <option value="Giết người" <?php echo $filter_type === 'Giết người' ? 'selected' : ''; ?>>Giết người</option>
              <option value="Hành hung" <?php echo $filter_type === 'Hành hung' ? 'selected' : ''; ?>>Hành hung</option>
              <option value="Cố ý gây thương tích" <?php echo $filter_type === 'Cố ý gây thương tích' ? 'selected' : ''; ?>>Cố ý gây thương tích</option>
              <option value="Hiếp dâm" <?php echo $filter_type === 'Hiếp dâm' ? 'selected' : ''; ?>>Hiếp dâm</option>
              <option value="Bắt cóc" <?php echo $filter_type === 'Bắt cóc' ? 'selected' : ''; ?>>Bắt cóc</option>
            </optgroup>
            <optgroup label="💊 Tội phạm về ma túy">
              <option value="Ma túy" <?php echo $filter_type === 'Ma túy' ? 'selected' : ''; ?>>Ma túy</option>
              <option value="Buôn bán ma túy" <?php echo $filter_type === 'Buôn bán ma túy' ? 'selected' : ''; ?>>Buôn bán ma túy</option>
              <option value="Vận chuyển ma túy" <?php echo $filter_type === 'Vận chuyển ma túy' ? 'selected' : ''; ?>>Vận chuyển ma túy</option>
              <option value="Tàng trữ ma túy" <?php echo $filter_type === 'Tàng trữ ma túy' ? 'selected' : ''; ?>>Tàng trữ ma túy</option>
            </optgroup>
            <optgroup label="🚫 Tệ nạn xã hội">
              <option value="Cờ bạc" <?php echo $filter_type === 'Cờ bạc' ? 'selected' : ''; ?>>Cờ bạc</option>
              <option value="Mại dâm" <?php echo $filter_type === 'Mại dâm' ? 'selected' : ''; ?>>Mại dâm</option>
              <option value="Tệ nạn xã hội" <?php echo $filter_type === 'Tệ nạn xã hội' ? 'selected' : ''; ?>>Tệ nạn xã hội</option>
            </optgroup>
            <optgroup label="🚨 Tội phạm khác">
              <option value="Khủng bố" <?php echo $filter_type === 'Khủng bố' ? 'selected' : ''; ?>>Khủng bố</option>
              <option value="Rửa tiền" <?php echo $filter_type === 'Rửa tiền' ? 'selected' : ''; ?>>Rửa tiền</option>
              <option value="Tham nhũng" <?php echo $filter_type === 'Tham nhũng' ? 'selected' : ''; ?>>Tham nhũng</option>
              <option value="Khác" <?php echo $filter_type === 'Khác' ? 'selected' : ''; ?>>Khác</option>
            </optgroup>
          </select>
        </div>
        <div class="filter-group">
          <label>Trạng thái</label>
          <select name="status">
            <option value="">Tất cả</option>
            <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
            <option value="reviewing" <?php echo $filter_status === 'reviewing' ? 'selected' : ''; ?>>Đang xem xét</option>
            <option value="investigating" <?php echo $filter_status === 'investigating' ? 'selected' : ''; ?>>Đang điều tra</option>
            <option value="resolved" <?php echo $filter_status === 'resolved' ? 'selected' : ''; ?>>Đã giải quyết</option>
            <option value="closed" <?php echo $filter_status === 'closed' ? 'selected' : ''; ?>>Đã đóng</option>
          </select>
        </div>
        <button type="submit" class="filter-btn">Lọc</button>
        <?php if (!empty($filter_type) || !empty($filter_status)): ?>
          <a href="reports_list.php" class="filter-btn" style="background: #6c757d; text-decoration: none; display: inline-block;">Xóa bộ lọc</a>
        <?php endif; ?>
      </form>
    </div>
    
    <!-- Reports Table -->
    <div class="reports-table">
             <div class="table-header">
         <h3>📊 Danh sách báo cáo (<?php echo isset($total_reports) ? $total_reports : 0; ?> báo cáo)</h3>
       </div>
      
             <div class="table-container">
         <?php if (!$reports || count($reports) == 0): ?>
           <div class="empty-state">
             <h3>📭 Chưa có báo cáo nào</h3>
             <p>Hãy tạo báo cáo đầu tiên để bắt đầu</p>
           </div>
         <?php else: ?>
           <table>
             <thead>
               <tr>
                 <th>ID</th>
                 <th>Thông tin tội phạm</th>
                 <th>Email</th>
                 <th>Loại sự cố hoặc tội danh</th>
                 <th>Địa điểm</th>
                 <th>Ngày xảy ra</th>
                 <th>Thời gian</th>
                 <th>Mô tả</th>
                 <th>File đính kèm</th>
                 <th>Mức ưu tiên</th>
                 <th>Trạng thái</th>
                 <th>Cán bộ phụ trách</th>
                 <th>Ghi chú</th>
                 <th>Ngày tạo</th>
                 <th>Cập nhật cuối</th>
               </tr>
             </thead>
             <tbody>
               <?php foreach ($reports as $report): ?>
                 <tr>
                   <td>#<?php echo isset($report['id']) ? $report['id'] : ''; ?></td>
                   <td>
                     <strong>👤 <?php echo htmlspecialchars($report['name'] ?? ''); ?></strong><br>
                     <small>📱 <?php echo htmlspecialchars($report['phone'] ?? ''); ?></small>
                   </td>
                   <td><?php echo !empty($report['email']) ? htmlspecialchars($report['email']) : '<em>Không có</em>'; ?></td>
                   <td>
                     <span style="font-weight: 600; color: #d32f2f;">
                       <?php echo htmlspecialchars($report['incident_type'] ?? ''); ?>
                     </span>
                   </td>
                   <td><?php echo htmlspecialchars($report['location'] ?? ''); ?></td>
                   <td><?php echo isset($report['incident_date']) ? date('d/m/Y', strtotime($report['incident_date'])) : ''; ?></td>
                   <td><?php echo $report['incident_time'] ?? ''; ?></td>
                   <td>
                     <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($report['description'] ?? ''); ?>">
                       <?php echo htmlspecialchars(substr($report['description'] ?? '', 0, 50)) . (strlen($report['description'] ?? '') > 50 ? '...' : ''); ?>
                     </div>
                   </td>
                   <td>
                     <?php if (!empty($report['evidence_file'])): ?>
                       <a href="<?php echo htmlspecialchars($report['evidence_file']); ?>" target="_blank" style="color: #2196f3; text-decoration: none;">
                         📎 Xem file
                       </a>
                     <?php else: ?>
                       <em>Không có</em>
                     <?php endif; ?>
                   </td>
                   <td>
                     <span class="priority-badge priority-<?php echo $report['priority'] ?? 'medium'; ?>">
                       <?php 
                       $priority_labels = [
                         'low' => 'Thấp',
                         'medium' => 'Trung bình',
                         'high' => 'Cao',
                         'urgent' => 'Khẩn cấp'
                       ];
                       echo $priority_labels[$report['priority'] ?? 'medium'] ?? ucfirst($report['priority'] ?? 'medium');
                       ?>
                     </span>
                   </td>
                   <td>
                     <span class="status-badge status-<?php echo $report['status'] ?? 'pending'; ?>">
                       <?php 
                       $status_labels = [
                         'pending' => 'Chờ xử lý',
                         'reviewing' => 'Đang xem xét',
                         'investigating' => 'Đang điều tra',
                         'resolved' => 'Đã giải quyết',
                         'closed' => 'Đã đóng'
                       ];
                       echo $status_labels[$report['status'] ?? 'pending'] ?? ($report['status'] ?? 'pending');
                       ?>
                     </span>
                   </td>
                   <td><?php echo !empty($report['assigned_officer']) ? htmlspecialchars($report['assigned_officer']) : '<em>Chưa phân công</em>'; ?></td>
                   <td>
                     <?php if (!empty($report['notes'])): ?>
                       <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($report['notes']); ?>">
                         <?php echo htmlspecialchars(substr($report['notes'], 0, 30)) . (strlen($report['notes']) > 30 ? '...' : ''); ?>
                       </div>
                     <?php else: ?>
                       <em>Không có</em>
                     <?php endif; ?>
                   </td>
                   <td><?php echo isset($report['created_at']) ? date('d/m/Y H:i', strtotime($report['created_at'])) : ''; ?></td>
                   <td><?php echo isset($report['updated_at']) ? date('d/m/Y H:i', strtotime($report['updated_at'])) : ''; ?></td>
                 </tr>
               <?php endforeach; ?>
             </tbody>
           </table>
         <?php endif; ?>
       </div>
    </div>
    
         <!-- Pagination -->
     <?php if ($total_pages > 1 && $total_reports > 0): ?>
       <div class="pagination">
         <?php if ($page > 1): ?>
           <a href="?page=<?php echo $page - 1; ?>&type=<?php echo $filter_type; ?>&status=<?php echo $filter_status; ?>">← Trước</a>
         <?php endif; ?>
         
         <?php for ($i = 1; $i <= $total_pages; $i++): ?>
           <?php if ($i == $page): ?>
             <span class="current"><?php echo $i; ?></span>
           <?php else: ?>
             <a href="?page=<?php echo $i; ?>&type=<?php echo $filter_type; ?>&status=<?php echo $filter_status; ?>"><?php echo $i; ?></a>
           <?php endif; ?>
         <?php endfor; ?>
         
         <?php if ($page < $total_pages): ?>
           <a href="?page=<?php echo $page + 1; ?>&type=<?php echo $filter_type; ?>&status=<?php echo $filter_status; ?>">Sau →</a>
         <?php endif; ?>
       </div>
     <?php endif; ?>
    
    <div style="text-align: center; margin-top: 32px;">
      <a href="report.php" style="background: #000000; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-family: 'Inter', sans-serif; font-weight: 500;">➕ Tạo báo cáo mới</a>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?> 