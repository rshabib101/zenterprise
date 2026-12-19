<?php $__env->startSection('title',$order_status->name.' Order'); ?>
<?php $__env->startSection('css'); ?>
<style>
/* ===================================================
   Mobile Order View (Saleecom Style)
   =================================================== */
@media (max-width: 767.98px) {
    /* Hide desktop-only sections */
    .desktop-order-view,
    .page-title-box {
        display: none !important;
    }

    .mobile-order-view {
        display: block !important;
    }

    /* Page container spacing */
    .content-page {
        padding: 0 !important;
    }
    .container-fluid {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
    .order_page {
        margin-top: 4px;
    }
    .order_page .card {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        margin-bottom: 0 !important;
    }
    .order_page .card-body {
        padding: 0 !important;
    }

    /* Mobile Header */
    .mobile-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 2px 6px;
    }
    .mobile-header-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .mobile-back-link {
        color: #101828;
        font-size: 20px;
        display: flex;
        align-items: center;
        text-decoration: none;
    }
    .mobile-header-title {
        font-size: 19px;
        font-weight: 700;
        color: #101828;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .mobile-agent-badge {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #5d3df2;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(93, 61, 242, 0.35);
    }
    .mobile-header-right {
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .mobile-square-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid #e4e7ec;
        background: #ffffff;
        color: #344054;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .mobile-square-btn:active {
        background: #f2f4f7;
    }
    .mobile-add-btn {
        height: 36px;
        padding: 0 13px;
        border-radius: 10px;
        border: 1px solid #e4e7ec;
        background: #ffffff;
        color: #344054;
        font-weight: 600;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .mobile-add-btn:active {
        background: #f2f4f7;
    }

    /* Mobile Search Bar */
    .mobile-search-wrapper {
        margin: 6px 0 10px;
    }
    .mobile-search-wrapper .form-control {
        border-radius: 10px 0 0 10px;
        border: 1px solid #d0d5dd;
        font-size: 13px;
        padding: 8px 12px;
    }
    .mobile-search-wrapper .btn {
        border-radius: 0 10px 10px 0;
        padding: 8px 14px;
        font-size: 13px;
    }

    /* Status Tab Pills (Horizontal Scroll) */
    .mobile-status-tabs-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding: 6px 2px 14px;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }
    .mobile-status-tabs-scroll::-webkit-scrollbar {
        display: none;
    }
    .mobile-tab-pill {
        white-space: nowrap;
        border-radius: 12px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #eaecf0;
        background: #ffffff;
        color: #344054;
        transition: all 0.2s;
    }
    .mobile-tab-pill.active {
        background: #5d3df2;
        color: #ffffff;
        border-color: #5d3df2;
        box-shadow: 0 2px 8px rgba(93, 61, 242, 0.3);
    }
    .mobile-tab-counter {
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 10px;
        background: #f2f4f7;
        color: #475467;
    }
    .mobile-tab-pill.active .mobile-tab-counter {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }

    /* Mobile Order Card */
    .mobile-order-card {
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 16px;
        padding: 13px 14px;
        margin-bottom: 12px;
        box-shadow: 0 1px 4px rgba(16, 24, 40, 0.04);
        position: relative;
    }

    /* Row 1: Checkbox, ID, Channel, Amount, Status, 3-dots */
    .mobile-row-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 9px;
    }
    .mobile-checkbox {
        width: 19px !important;
        height: 19px !important;
        border-radius: 5px !important;
        border: 1.5px solid #d0d5dd !important;
        cursor: pointer;
        margin: 0 !important;
    }
    .mobile-order-id-link {
        font-size: 14px;
        font-weight: 700;
        color: #5d3df2;
        text-decoration: underline !important;
        margin-left: 2px;
    }
    .mobile-channel-badge {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 5px;
        background: #f4f3ff;
        color: #5925dc;
    }
    .mobile-order-price {
        font-size: 16px;
        font-weight: 800;
        color: #101828;
        margin-left: 2px;
    }
    .mobile-status-pill {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 3px 9px;
        border-radius: 12px;
        white-space: nowrap;
    }
    .mobile-status-pill.status-pending { background: #fee4e2; color: #d92d20; }
    .mobile-status-pill.status-confirmed { background: #fef0c7; color: #b54708; }
    .mobile-status-pill.status-processing { background: #e0f2fe; color: #0284c7; }
    .mobile-status-pill.status-shipped,
    .mobile-status-pill.status-on-delivery { background: #f3e8ff; color: #7e22ce; }
    .mobile-status-pill.status-delivered { background: #dcfce7; color: #15803d; }
    .mobile-status-pill.status-cancelled,
    .mobile-status-pill.status-cancel,
    .mobile-status-pill.status-return { background: #fee2e2; color: #b91c1c; }
    .mobile-status-pill.status-hold { background: #ffedd5; color: #c2410c; }
    
    .mobile-dots-action-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f2f4f7;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #667085;
        font-size: 14px;
        cursor: pointer;
        padding: 0;
    }

    /* Row 2: Courier Fraud / Delivery Rate & Payment Status */
    .mobile-row-metrics {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 9px;
    }
    .mobile-rate-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none !important;
    }
    .mobile-rate-badge.rate-safe {
        background: #ecfdf3;
        color: #027a48;
        border: 1px solid #a6f4c5;
    }
    .mobile-rate-badge.rate-warning {
        background: #fffaeb;
        color: #b54708;
        border: 1px solid #fedf89;
    }
    .mobile-rate-badge.rate-risk {
        background: #fef3f2;
        color: #b42318;
        border: 1px solid #fee4e2;
    }
    .mobile-rate-badge.rate-checking {
        background: #fff8eb;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    
    .mobile-payment-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .mobile-payment-badge.payment-unpaid {
        background: #fef3f2;
        color: #b42318;
        border: 1px solid #fee4e2;
    }
    .mobile-payment-badge.payment-paid {
        background: #ecfdf3;
        color: #027a48;
        border: 1px solid #a6f4c5;
    }
    .mobile-payment-badge.payment-partial {
        background: #fffaeb;
        color: #b54708;
        border: 1px solid #fedf89;
    }

    /* Row 3: Customer Info */
    .mobile-row-customer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 6px;
    }
    .mobile-customer-name {
        font-size: 14px;
        font-weight: 700;
        color: #101828;
    }
    .mobile-customer-phone {
        font-size: 13px;
        font-weight: 500;
        color: #475467;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .mobile-copy-btn {
        background: transparent;
        border: none;
        padding: 0 2px;
        color: #98a2b3;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }
    .mobile-action-circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        transition: transform 0.15s;
    }
    .mobile-action-circle:active {
        transform: scale(0.92);
    }
    .mobile-wa-circle {
        background: #e7f8ee;
        color: #25d366;
        border: 1px solid #bbf0cf;
    }
    .mobile-tel-circle {
        background: #eff8ff;
        color: #0088cc;
        border: 1px solid #b2ddff;
    }
    .mobile-order-datetime {
        font-size: 11px;
        color: #98a2b3;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Row 4: Address */
    .mobile-row-address {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-bottom: 9px;
    }
    .mobile-address-pin {
        color: #f79009;
        font-size: 13px;
        line-height: 1.2;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .mobile-address-content {
        font-size: 12px;
        color: #475467;
        line-height: 1.4;
    }

    /* Row 5: Product Items */
    .mobile-row-products {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-top: 5px;
        border-top: 1px dashed #f2f4f7;
    }
    .mobile-product-entry {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mobile-thumb-box {
        position: relative;
        width: 42px;
        height: 42px;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .mobile-thumb-img {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eaecf0;
    }
    .mobile-thumb-fallback {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #f2f4f7;
        color: #98a2b3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .mobile-item-qty-circle {
        position: absolute;
        top: -6px;
        left: -6px;
        background: #f04438;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }
    .mobile-product-meta {
        flex-grow: 1;
        min-width: 0;
    }
    .mobile-product-heading {
        font-size: 13px;
        font-weight: 600;
        color: #1d2939;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .mobile-product-subtag {
        font-size: 11px;
        font-weight: 600;
        color: #5d3df2;
        margin-top: 2px;
    }
    .mobile-item-qty-display {
        font-size: 13px;
        font-weight: 600;
        color: #667085;
        white-space: nowrap;
        margin-left: auto;
    }

    /* Note Banner */
    .mobile-note-banner {
        background: #fef9c3;
        color: #854d0e;
        border: 1px solid #fef08a;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
    }

    /* Floating Bottom Action Dock */
    .mobile-action-dock {
        position: fixed;
        bottom: 16px;
        left: 12px;
        right: 12px;
        background: #e9e6fd;
        border: 1px solid #d4ceff;
        border-radius: 16px;
        padding: 10px 14px;
        box-shadow: 0 8px 24px rgba(93, 61, 242, 0.22);
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: space-between;
        backdrop-filter: blur(8px);
        animation: slideUpDock 0.25s ease-out;
    }
    .mobile-action-dock.active {
        display: flex !important;
    }
    .dock-title {
        font-size: 13px;
        font-weight: 700;
        color: #5d3df2;
    }
    .dock-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .dock-btn {
        background: #ffffff;
        color: #344054;
        border: 1px solid #d0d5dd;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 11px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none !important;
    }
    .dock-btn-close {
        background: #f04438;
        color: #ffffff;
        border: none;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
    }

    @keyframes slideUpDock {
        from { transform: translateY(100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
}

@media (min-width: 768px) {
    .mobile-order-view {
        display: none !important;
    }
    .desktop-order-view {
        display: block !important;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="<?php echo e(route('admin.order.create')); ?>" class="btn btn-danger rounded-pill"><i class="fe-shopping-cart"></i> POS Create</a>
                </div>
                <h4 class="page-title"><?php echo e($order_status->name); ?> Order (<?php echo e($order_status->orders_count); ?>)</h4>
            </div>
        </div>
    </div>        
    <div class="row order_page">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="desktop-order-view">
                        <div class="row mb-3">
                            <div class="col-sm-8">
                                <ul class="action2-btn list-unstyled d-flex gap-2 p-0 m-0">
                                    <li><a data-bs-toggle="modal" data-bs-target="#asignUser" class="btn rounded-pill btn-success"><i class="fe-plus"></i> Assign</a></li>
                                    <li><a data-bs-toggle="modal" data-bs-target="#changeStatus" class="btn rounded-pill btn-primary"><i class="fe-plus"></i> Status</a></li>
                                    <li><a href="<?php echo e(route('admin.order.bulk_destroy')); ?>" class="btn rounded-pill btn-danger order_delete"><i class="fe-plus"></i> Delete</a></li>
                                    <li><a href="<?php echo e(route('admin.order.order_print')); ?>" class="btn rounded-pill btn-info multi_order_print"><i class="fe-printer"></i> Print</a></li>
                                    <li><a href="<?php echo e(route('admin.order.order_print')); ?>" class="btn rounded-pill btn-secondary multi_label_print"><i class="fe-tag"></i> Label</a></li>
                                    <?php if($steadfast): ?>
                                        <li><a href="<?php echo e(route('admin.bulk_courier', 'steadfast')); ?>?status=5" class="btn rounded-pill btn-info multi_order_courier"><i class="fe-truck"></i> Steadfast</a></li>
                                    <?php endif; ?>
                                    <?php if($pathao_info): ?>
                                        <li><a data-bs-toggle="modal" data-bs-target="#pathao" class="btn rounded-pill btn-warning"><i class="fe-truck"></i> Pathao</a></li>
                                    <?php endif; ?>
                                    <?php if(isset($redx_info) && $redx_info): ?>
                                        <li><a href="<?php echo e(route('admin.bulk_courier', 'redx')); ?>?status=5" class="btn rounded-pill btn-warning multi_order_courier" style="background-color: #f59e0b; border-color: #f59e0b;"><i class="fe-truck"></i> RedX</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <div class="col-sm-4">
                                <form class="custom_form" method="GET">
                                    <div class="form-group d-flex">
                                        <input type="text" name="keyword" placeholder="Search" class="form-control me-2">
                                        <button class="btn rounded-pill btn-info">Search</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped w-100">
                                <thead>
                                    <tr>
                                        <th style="width:2%;">
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="checkbox" class="form-check-input checkall" value="">
                                                </label>
                                            </div>
                                        </th>
                                        <th style="width:2%;">SL</th>
                                        <th style="width:8%;">Action</th>
                                        <th style="width:7%;">Invoice</th>
                                        <th style="width:6%;">Image</th>
                                        <th style="width:9%;">Date</th>
                                        <th style="width:12%;">Name</th>
                                        <th style="width:8%;">Type</th>
                                        <th style="width:10%;">Vendor</th>
                                        <th style="width:8%;">Reseller</th>
                                        <th style="width:8%;">IP</th>
                                        <th style="width:10%;">Order Note</th>
                                        <th style="width:10%;">Admin Note</th>
                                        <th style="width:10%;">Amount</th>
                                        <th style="width:10%;">Status</th>
                                        <th style="width:12%;">Courier</th>
                                        <th>Track</th>
                                        <th>Fraud Check</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $show_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><input type="checkbox" class="checkbox form-check-input" value="<?php echo e($value->id); ?>"></td>
                                            <td><?php echo e($loop->iteration); ?></td>
                                            <td>
                                                <div class="button-list custom-btn-list">
                                                    <a href="<?php echo e(route('admin.order.invoice', ['invoice_id' => $value->invoice_id])); ?>" title="Invoice"><i class="fe-eye"></i></a>
                                                    <a href="<?php echo e(route('admin.order.process', ['invoice_id' => $value->invoice_id])); ?>" title="Process"><i class="fe-settings"></i></a>
                                                    <a href="<?php echo e(route('admin.order.edit', ['invoice_id' => $value->invoice_id])); ?>" title="Edit"><i class="fe-edit"></i></a>
                                                    <form method="post" action="<?php echo e(route('admin.order.destroy')); ?>" class="d-inline">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" value="<?php echo e($value->id); ?>" name="id">
                                                        <button type="submit" title="Delete" class="delete-confirm btn btn-link p-0" style="color:inherit;"><i class="fe-trash-2"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td><?php echo e($value->invoice_id); ?></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-1 flex-wrap" style="min-width: 48px;">
                                                    <?php $__currentLoopData = $value->orderDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php
                                                            $prodImg = null;
                                                            if ($item->image && $item->image->image) {
                                                                $prodImg = $item->image->image;
                                                            } elseif ($item->product && $item->product->image && $item->product->image->image) {
                                                                $prodImg = $item->product->image->image;
                                                            }
                                                        ?>
                                                        <div style="position: relative; display: inline-block;">
                                                            <?php if($prodImg): ?>
                                                                <img src="<?php echo e(asset($prodImg)); ?>" alt="<?php echo e($item->product_name); ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;" title="<?php echo e($item->product_name); ?> - <?php echo e($item->product_size ?: ($item->product_color ?: '')); ?>">
                                                            <?php else: ?>
                                                                <div style="width: 40px; height: 40px; border-radius: 6px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 15px; color: #94a3b8;" title="<?php echo e($item->product_name); ?>">
                                                                    <i class="fe-package"></i>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if($item->qty > 1): ?>
                                                                <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; font-size: 9px; font-weight: 700; width: 17px; height: 17px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1.5px solid #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.2);"><?php echo e($item->qty); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo e(date('d-m-Y', strtotime($value->updated_at))); ?><br>
                                                <?php echo e(date('h:i:s a', strtotime($value->updated_at))); ?>

                                            </td>
                                            <td>
                                                <?php
                                                    $custName = $value->shipping ? $value->shipping->name : ($value->customer ? $value->customer->name : '');
                                                    $custPhone = $value->shipping ? $value->shipping->phone : ($value->customer ? $value->customer->phone : '');
                                                    $cleanPhone = preg_replace('/[^0-9]/', '', $custPhone);
                                                    if (str_starts_with($cleanPhone, '0')) {
                                                        $waPhone = '88' . $cleanPhone;
                                                    } elseif (!str_starts_with($cleanPhone, '880') && strlen($cleanPhone) == 10) {
                                                        $waPhone = '880' . $cleanPhone;
                                                    } else {
                                                        $waPhone = $cleanPhone;
                                                    }
                                                ?>
                                                <strong><?php echo e($custName ?: 'No Name'); ?></strong>
                                                <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                                    <span class="text-muted" style="font-size: 13px; font-family: monospace;"><?php echo e($custPhone); ?></span>
                                                    <?php if($custPhone): ?>
                                                        <button type="button" class="btn btn-xs p-0 border-0 bg-transparent" onclick="copyToClipboard('<?php echo e($custPhone); ?>')" title="Copy Phone Number" style="cursor: pointer; color: #64748b; line-height: 1;">
                                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                                        </button>
                                                        <a href="https://wa.me/<?php echo e($waPhone); ?>" target="_blank" class="d-inline-flex align-items-center justify-content-center text-decoration-none" title="Chat on WhatsApp" style="width: 20px; height: 20px; border-radius: 50%; background: #e7f8ee; color: #25d366;">
                                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                                        </a>
                                                        <a href="tel:<?php echo e($custPhone); ?>" class="d-inline-flex align-items-center justify-content-center text-decoration-none" title="Call Customer" style="width: 20px; height: 20px; border-radius: 50%; background: #eff8ff; color: #0088cc;">
                                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.24.2 2.45.57 3.57a1 1 0 01-.25 1.02l-2.2 2.2z"/></svg>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                    $items = $value->orderDetails;
                                                    $types = [];
                                                    foreach ($items as $item) {
                                                        if ($item->product && $item->product->is_digital == 1) {
                                                            $types[] = 'Digital';
                                                        } else {
                                                            $types[] = 'Physical';
                                                        }
                                                    }
                                                    $types = array_unique($types);
                                                    if (count($types) === 1) {
                                                        echo $types[0];
                                                    } else {
                                                        echo "Mixed";
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $vendors = [];
                                                    if ($value->orderDetails) {
                                                        foreach ($value->orderDetails as $item) {
                                                            if ($item->vendor && $item->vendor->shop_name) {
                                                                $vendors[$item->vendor->id] = $item->vendor->shop_name;
                                                            }
                                                        }
                                                    }
                                                    $uniqueVendors = array_unique($vendors);
                                                ?>
                                                <?php if(count($uniqueVendors) > 0): ?>
                                                    <?php $__currentLoopData = $uniqueVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendorName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <span class="badge bg-primary mb-1 d-block"><?php echo e($vendorName); ?></span>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($value->reseller_profit): ?>
                                                    <?php if($value->user): ?>
                                                        <span class="badge bg-info" title="Reseller: <?php echo e($value->user->name); ?>">
                                                            <i class="fe-user"></i> <?php echo e(Str::limit($value->user->name, 15)); ?>

                                                        </span>
                                                        <br>
                                                        <small class="text-muted" style="font-size: 0.7rem;">Profit: ৳<?php echo e(number_format($value->reseller_profit, 0)); ?></small>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Reseller Order</span>
                                                        <br>
                                                        <small class="text-muted" style="font-size: 0.7rem;">Profit: ৳<?php echo e(number_format($value->reseller_profit, 0)); ?></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span><?php echo e($value->ip_address); ?></span>
                                                    <?php if($value->ip_address): ?>
                                                        <?php
                                                            $isBlocked = in_array($value->ip_address, isset($blockedIps) ? $blockedIps : []);
                                                        ?>
                                                        <?php if($isBlocked): ?>
                                                            <span class="badge bg-secondary" title="This IP is already blocked">
                                                                <i class="fe-shield"></i> Blocked
                                                            </span>
                                                        <?php else: ?>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-danger block-ip-btn" 
                                                                    data-ip="<?php echo e($value->ip_address); ?>"
                                                                    data-reason="ফেইক অর্ডার"
                                                                    title="Block this IP - ফেইক অর্ডার">
                                                                <i class="fe-shield-off"></i> Block
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <?php
                                                    $orderNote = !empty($value->order_note) ? $value->order_note : (!empty($value->note) ? $value->note : ($value->order_note ?? $value->note ?? ''));
                                                ?>
                                                <div class="d-none order-note-content-<?php echo e($value->id); ?>"><?php echo e($orderNote); ?></div>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-info note-modal-btn"
                                                    onclick="openNoteModal(this)"
                                                    data-type="order"
                                                    data-id="<?php echo e($value->id); ?>"
                                                >
                                                    <?php echo e($orderNote ? 'View' : 'Add'); ?>

                                                </button>
                                            </td>

                                            
                                            <td>
                                                <div class="d-none admin-note-content-<?php echo e($value->id); ?>"><?php echo e($value->admin_note ?? ''); ?></div>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-warning note-modal-btn"
                                                    onclick="openNoteModal(this)"
                                                    data-type="admin"
                                                    data-id="<?php echo e($value->id); ?>"
                                                >
                                                    <?php echo e($value->admin_note ? 'View' : 'Add'); ?>

                                                </button>
                                            </td>

                                            
                                            <td>
                                                <?php
                                                    $payment = \App\Models\Payment::where('order_id', $value->id)->first();
                                                    $paid = $payment ? floatval($payment->amount) : 0;
                                                    $total = floatval($value->amount);
                                                    $showAmount = $total;
                                                    if ($paid > 0 && $paid < $total) {
                                                        $showAmount = $total - $paid;
                                                    }
                                                ?>
                                                ৳<?php echo e(number_format($showAmount, 2)); ?>

                                            </td>

                                            <td><?php echo e($value->status ? $value->status->name : ''); ?></td>

                                            
                                            <td>
                                                <?php
                                                    $trackingId = isset($value->courier_tracking_id) ? $value->courier_tracking_id : $value->consignment_id;
                                                    $courierType = $value->courier_type;
                                                    
                                                    if (!$courierType && $value->consignment_id) {
                                                        $courierType = 'steadfast';
                                                    }
                                                    if (!$courierType && $trackingId) {
                                                        $courierType = 'steadfast';
                                                    }
                                                ?>
                                                
                                                <?php if($trackingId): ?>
                                                    <?php
                                                        $courierName = ucfirst(isset($courierType) ? $courierType : 'Steadfast');
                                                        $ct = isset($courierType) ? strtolower($courierType) : 'steadfast';
                                                        if ($ct === 'pathao') { $courierColor = 'info'; }
                                                        elseif ($ct === 'steadfast') { $courierColor = 'primary'; }
                                                        elseif ($ct === 'redx') { $courierColor = 'warning'; }
                                                        else { $courierColor = 'primary'; }
                                                    ?>
                                                    <div>
                                                        <span class="badge bg-<?php echo e($courierColor); ?> mb-1">
                                                            <i class="fe-truck"></i> <?php echo e($courierName); ?>

                                                        </span>
                                                        <br>
                                                        <small class="text-muted" style="font-size: 0.75rem;">
                                                            ID: <?php echo e(Str::limit($trackingId, 15)); ?>

                                                        </small>
                                                        <?php if($value->courier_sent_at): ?>
                                                            <br>
                                                            <small class="text-muted" style="font-size: 0.7rem;">
                                                                <?php echo e(date('d-m-Y', strtotime($value->courier_sent_at))); ?>

                                                            </small>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php
                                                    $trackingId = isset($value->courier_tracking_id) ? $value->courier_tracking_id : $value->consignment_id;
                                                    $courierType = $value->courier_type;
                                                    
                                                    if (!$courierType && $value->consignment_id) {
                                                        $courierType = 'steadfast';
                                                    }
                                                ?>
                                                
                                                <?php if(!empty($trackingId)): ?>
                                                    <?php if($courierType == 'pathao'): ?>
                                                        <a href="https://merchant.pathao.com/public-tracking?consignment_id=<?php echo e($trackingId); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info">
                                                            <i class="fe-truck"></i> Track
                                                        </a>
                                                    <?php elseif($courierType == 'steadfast' || (!$courierType && $trackingId)): ?>
                                                        <a href="https://steadfast.com.bd/t/<?php echo e($trackingId); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                                                            <i class="fe-truck"></i> Track
                                                        </a>
                                                    <?php elseif($courierType == 'redx'): ?>
                                                        <a href="https://redx.com.bd/track/<?php echo e($trackingId); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning">
                                                            <i class="fe-truck"></i> Track
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary"><?php echo e($trackingId); ?></span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">কোন রেকর্ড নেই</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if(is_null($value->fraud_rate)): ?>
                                                     <a href="javascript:void(0);" 
                                                    class="btn btn-sm fraud-check"
                                                    data-mobile="<?php echo e($custPhone); ?>"
                                                    style="background:#fb8709; color:#fff; padding:5px 12px; border-radius:6px; font-size:13px;">
                                                    চেকিং
                                                </a>
                                                <?php else: ?>
                                                    <a href="javascript:void(0);" 
                                                       class="btn btn-sm fraud-check <?php echo e($value->fraud_rate >= 80 ? 'btn-success' : 'btn-danger'); ?>"
                                                       data-mobile="<?php echo e($custPhone); ?>"
                                                       data-id="<?php echo e($value->id); ?>"
                                                       style="padding:5px 12px; border-radius:6px; font-size:13px;">
                                                        <?php echo e($value->fraud_rate); ?>% <?php echo e($value->fraud_rate >= 80 ? 'নিরাপদ' : 'ঝুঁকি'); ?>

                                                    </a>
                                                <?php endif; ?>
                                            </td>

                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ==============================================
                         MOBILE ORDER VIEW (Saleecom Style)
                         ============================================== -->
                    <div class="mobile-order-view">
                        <!-- Mobile Top Header Bar -->
                        <div class="mobile-header-bar">
                            <div class="mobile-header-left">
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="mobile-back-link" title="Dashboard">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                </a>
                                <h4 class="mobile-header-title">Order list</h4>
                                <div class="mobile-agent-badge" title="Agent">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                                </div>
                            </div>
                            <div class="mobile-header-right">
                                <button type="button" class="mobile-square-btn" data-bs-toggle="collapse" data-bs-target="#mobileSearchBox" title="Search">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                </button>
                                <button type="button" class="mobile-square-btn" data-bs-toggle="modal" data-bs-target="#changeStatus" title="Status">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                                </button>
                                <a href="<?php echo e(route('admin.order.create')); ?>" class="mobile-add-btn">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                    Add
                                </a>
                            </div>
                        </div>

                        <!-- Mobile Collapsible Search -->
                        <div class="collapse <?php echo e(request('keyword') ? 'show' : ''); ?>" id="mobileSearchBox">
                            <div class="mobile-search-wrapper">
                                <form method="GET">
                                    <div class="input-group">
                                        <input type="text" name="keyword" value="<?php echo e(request('keyword')); ?>" placeholder="ইনভয়েস বা মোবাইল নাম্বার খুঁজুন..." class="form-control">
                                        <button class="btn btn-primary" type="submit"><i class="fe-search"></i></button>
                                        <?php if(request('keyword')): ?>
                                            <a href="<?php echo e(url()->current()); ?>" class="btn btn-light"><i class="fe-x"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Mobile Status Tabs (Horizontal Scrollable Pills) -->
                        <div class="mobile-status-tabs-scroll">
                            <?php $activeSlug = request()->route('slug') ?? 'all'; ?>
                            <a href="<?php echo e(route('admin.orders', 'all')); ?>" class="mobile-tab-pill <?php echo e($activeSlug == 'all' ? 'active' : ''); ?>">
                                All Data
                                <?php if($activeSlug == 'all' && isset($order_status->orders_count)): ?>
                                    <span class="mobile-tab-counter"><?php echo e($order_status->orders_count); ?></span>
                                <?php endif; ?>
                            </a>
                            <?php if(isset($orderstatus)): ?>
                                <?php $__currentLoopData = $orderstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('admin.orders', $st->slug)); ?>" class="mobile-tab-pill <?php echo e($activeSlug == $st->slug ? 'active' : ''); ?>">
                                        <?php echo e($st->name); ?>

                                        <?php if($activeSlug == $st->slug && isset($order_status->orders_count)): ?>
                                            <span class="mobile-tab-counter"><?php echo e($order_status->orders_count); ?></span>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>

                        <!-- Mobile Order Cards List -->
                        <div class="mobile-cards-list">
                            <?php $__empty_1 = true; $__currentLoopData = $show_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $payment = \App\Models\Payment::where('order_id', $value->id)->first();
                                    $paid = $payment ? floatval($payment->amount) : 0;
                                    $total = floatval($value->amount);
                                    $showAmount = $total;
                                    if ($paid > 0 && $paid < $total) {
                                        $showAmount = $total - $paid;
                                    }

                                    $paymentStatus = 'UNPAID';
                                    if ($paid >= $total && $total > 0) {
                                        $paymentStatus = 'PAID';
                                    } elseif ($paid > 0) {
                                        $paymentStatus = 'PARTIAL';
                                    }

                                    $channel = 'WEB';
                                    if ($value->reseller_profit || ($value->user && $value->user->role_id)) {
                                        $channel = 'RESELLER';
                                    } elseif (strtolower($value->order_type ?? '') == 'pos') {
                                        $channel = 'POS';
                                    } elseif (!empty($value->source) && stripos($value->source, 'fb') !== false) {
                                        $channel = 'FB ADS';
                                    }

                                    $custName = $value->shipping ? $value->shipping->name : ($value->customer ? $value->customer->name : 'No Name');
                                    $phone = $value->shipping ? $value->shipping->phone : ($value->customer ? $value->customer->phone : '');
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $waPhone = '88' . $cleanPhone;
                                    } elseif (!str_starts_with($cleanPhone, '880') && strlen($cleanPhone) == 10) {
                                        $waPhone = '880' . $cleanPhone;
                                    } else {
                                        $waPhone = $cleanPhone;
                                    }

                                    $statusName = $value->status ? $value->status->name : 'Pending';
                                    $statusSlug = $value->status ? strtolower($value->status->slug) : 'pending';

                                    $orderNote = !empty($value->order_note) ? $value->order_note : (!empty($value->note) ? $value->note : ($value->order_note ?? $value->note ?? ''));
                                    $noteDisplay = $value->admin_note ?: $orderNote;
                                ?>

                                <div class="mobile-order-card" id="mobile-card-<?php echo e($value->id); ?>">
                                    <div class="d-none order-note-content-<?php echo e($value->id); ?>"><?php echo e($orderNote); ?></div>
                                    <div class="d-none admin-note-content-<?php echo e($value->id); ?>"><?php echo e($value->admin_note ?? ''); ?></div>
                                    <!-- Row 1: Checkbox, ID, Channel, Price, Status, 3-dots -->
                                    <div class="mobile-row-top">
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="checkbox" class="form-check-input checkbox mobile-checkbox" value="<?php echo e($value->id); ?>">
                                            <a href="<?php echo e(route('admin.order.invoice', ['invoice_id' => $value->invoice_id])); ?>" class="mobile-order-id-link">
                                                #<?php echo e($value->invoice_id); ?>

                                            </a>
                                            <span class="mobile-channel-badge"><?php echo e($channel); ?></span>
                                            <span class="mobile-order-price">৳ <?php echo e(number_format($showAmount, 0)); ?></span>
                                        </div>

                                        <div class="d-flex align-items-center gap-2">
                                            <span class="mobile-status-pill status-<?php echo e($statusSlug); ?>">
                                                <?php echo e(strtoupper($statusName)); ?>

                                            </span>

                                            <div class="dropdown">
                                                <button class="mobile-dots-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fe-more-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.order.invoice', ['invoice_id' => $value->invoice_id])); ?>"><i class="fe-eye me-2 text-info"></i> ইনভয়েস</a></li>
                                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.order.process', ['invoice_id' => $value->invoice_id])); ?>"><i class="fe-settings me-2 text-primary"></i> প্রসেস</a></li>
                                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.order.edit', ['invoice_id' => $value->invoice_id])); ?>"><i class="fe-edit me-2 text-warning"></i> এডিট</a></li>
                                                    <li><a class="dropdown-item note-modal-btn" href="javascript:void(0);" onclick="openNoteModal(this)" data-type="order" data-id="<?php echo e($value->id); ?>"><i class="fe-file-text me-2 text-info"></i> অর্ডার নোট</a></li>
                                                    <li><a class="dropdown-item note-modal-btn" href="javascript:void(0);" onclick="openNoteModal(this)" data-type="admin" data-id="<?php echo e($value->id); ?>"><i class="fe-message-square me-2 text-secondary"></i> অ্যাডমিন নোট</a></li>
                                                    <?php if($value->ip_address): ?>
                                                        <li><a class="dropdown-item block-ip-btn text-danger" href="javascript:void(0);" data-ip="<?php echo e($value->ip_address); ?>" data-reason="ফেইক অর্ডার"><i class="fe-shield-off me-2"></i> ব্লক আইপি</a></li>
                                                    <?php endif; ?>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form method="post" action="<?php echo e(route('admin.order.destroy')); ?>">
                                                            <?php echo csrf_field(); ?>
                                                            <input type="hidden" value="<?php echo e($value->id); ?>" name="id">
                                                            <button type="submit" class="dropdown-item text-danger delete-confirm"><i class="fe-trash-2 me-2"></i> ডিলিট</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Row 2: Courier Success Rate & Payment Status -->
                                    <div class="mobile-row-metrics">
                                        <?php if(is_null($value->fraud_rate)): ?>
                                            <a href="javascript:void(0);" 
                                               class="mobile-rate-badge rate-checking fraud-check" 
                                               data-mobile="<?php echo e($phone); ?>" 
                                               data-id="<?php echo e($value->id); ?>">
                                                <span class="rate-icon">📊</span> চেকিং <i class="fe-external-link ms-1" style="font-size: 10px;"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="javascript:void(0);" 
                                               class="mobile-rate-badge <?php echo e($value->fraud_rate >= 80 ? 'rate-safe' : ($value->fraud_rate >= 50 ? 'rate-warning' : 'rate-risk')); ?> fraud-check" 
                                               data-mobile="<?php echo e($phone); ?>" 
                                               data-id="<?php echo e($value->id); ?>">
                                                <span class="rate-icon">📊</span> <?php echo e($value->fraud_rate); ?>% <i class="fe-external-link ms-1" style="font-size: 10px;"></i>
                                            </a>
                                        <?php endif; ?>

                                        <span class="mobile-payment-badge payment-<?php echo e(strtolower($paymentStatus)); ?>">
                                            <?php echo e($paymentStatus); ?>

                                        </span>
                                    </div>

                                    <!-- Row 3: Customer Info (Name, Phone, Copy, WhatsApp, Call, Date) -->
                                    <div class="mobile-row-customer">
                                        <div class="d-flex align-items-center flex-wrap gap-1 flex-grow-1">
                                            <span class="mobile-customer-name"><?php echo e(Str::limit($custName, 18)); ?></span>
                                            <span class="mobile-customer-phone"><?php echo e($phone); ?></span>

                                            <?php if($phone): ?>
                                                <button type="button" class="mobile-copy-btn" onclick="copyToClipboard('<?php echo e($phone); ?>')" title="Copy Phone">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                                </button>
                                                
                                                <a href="https://wa.me/<?php echo e($waPhone); ?>" target="_blank" class="mobile-action-circle mobile-wa-circle" title="WhatsApp Chat">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                                </a>
                                                
                                                <a href="tel:<?php echo e($phone); ?>" class="mobile-action-circle mobile-tel-circle" title="Call">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.24.2 2.45.57 3.57a1 1 0 01-.25 1.02l-2.2 2.2z"/></svg>
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                        <span class="mobile-order-datetime">
                                            <?php echo e(date('M d, h:i A', strtotime($value->created_at ?? $value->updated_at))); ?>

                                        </span>
                                    </div>

                                    <!-- Row 4: Address -->
                                    <div class="mobile-row-address">
                                        <span class="mobile-address-pin">📍</span>
                                        <span class="mobile-address-content">
                                            <?php echo e($value->shipping ? $value->shipping->address : 'No address provided'); ?>

                                        </span>
                                    </div>

                                    <!-- Row 5: Product Items -->
                                    <div class="mobile-row-products">
                                        <?php $__currentLoopData = $value->orderDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $prodImg = null;
                                                if ($item->image && $item->image->image) {
                                                    $prodImg = $item->image->image;
                                                } elseif ($item->product && $item->product->image && $item->product->image->image) {
                                                    $prodImg = $item->product->image->image;
                                                }
                                            ?>
                                            <div class="mobile-product-entry">
                                                <div class="mobile-thumb-box">
                                                    <?php if($prodImg): ?>
                                                        <img src="<?php echo e(asset($prodImg)); ?>" alt="<?php echo e($item->product_name); ?>" class="mobile-thumb-img">
                                                    <?php else: ?>
                                                        <div class="mobile-thumb-fallback">
                                                            <i class="fe-package"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <span class="mobile-item-qty-circle"><?php echo e($item->qty); ?></span>
                                                </div>

                                                <div class="mobile-product-meta">
                                                    <div class="mobile-product-heading"><?php echo e(Str::limit($item->product_name, 35)); ?></div>
                                                    <?php if($item->product_size || $item->product_color): ?>
                                                        <div class="mobile-product-subtag"><?php echo e($item->product_size ?: $item->product_color); ?></div>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="mobile-item-qty-display">x<?php echo e($item->qty); ?></div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>

                                    <!-- Row 6: Note (if exists) -->
                                    <div class="mobile-note-banner" id="mobile-note-<?php echo e($value->id); ?>" style="<?php echo e($noteDisplay ? '' : 'display:none;'); ?>">
                                        <i class="fe-message-square"></i>
                                        <span class="note-text"><?php echo e($noteDisplay); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="card p-4 text-center">
                                    <p class="text-muted mb-0">কোনো অর্ডার পাওয়া যায়নি।</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Mobile Floating Bottom Action Dock -->
                        <div class="mobile-action-dock" id="mobileActionDock">
                            <span class="dock-title">
                                <span id="mobileSelectedCount">0</span>টি সিলেক্টেড
                            </span>
                            <div class="dock-buttons">
                                <button type="button" class="dock-btn" data-bs-toggle="modal" data-bs-target="#changeStatus">
                                    <i class="fe-refresh-cw"></i> স্ট্যাটাস
                                </button>
                                <button type="button" class="dock-btn" data-bs-toggle="modal" data-bs-target="#asignUser">
                                    <i class="fe-user"></i> এসাইন
                                </button>
                                <?php if($steadfast): ?>
                                    <a href="<?php echo e(route('admin.bulk_courier', 'steadfast')); ?>?status=5" class="dock-btn multi_order_courier" title="Steadfast">
                                        <i class="fe-truck"></i> কুরিয়ার
                                    </a>
                                <?php endif; ?>
                                <button type="button" class="dock-btn-close" id="mobileClearSelectionBtn" title="Clear">
                                    <i class="fe-x"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="custom-paginate mt-3">
                        <?php echo e($show_data->links('pagination::bootstrap-4')); ?>

                    </div>
                </div> </div> </div></div>
</div>

<div class="modal fade" id="asignUser" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Assign User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo e(route('admin.order.assign')); ?>" id="order_assign">
        <div class="modal-body">
            <div class="form-group">
                <select name="user_id" id="user_id" class="form-control">
                    <option value="">Select..</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="changeStatus" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Change Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo e(route('admin.order.status')); ?>" id="order_status_form" novalidate>
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label">Select Status <span class="text-danger">*</span></label>
                <select name="order_status" id="order_status" class="form-control">
                    <option value="">Select Status..</option>
                    <?php if(isset($orderstatus) && $orderstatus->count() > 0): ?>
                        <?php $__currentLoopData = $orderstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <option value="">No status available</option>
                    <?php endif; ?>
                </select>
                <small class="text-muted">Select orders first, then choose status</small>
                <div class="invalid-feedback" id="status_error" style="display: none;">Please select a status</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-success">Update Status</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="pathao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pathao Courier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo e(route('admin.order.pathao')); ?>" id="order_sendto_pathao" method="POST">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="order_ids" id="pathao_order_ids" value="">
      <div class="modal-body">
        <div class="form-group">
            <label for="pathaostore" class="form-label">Store</label>
           <select name="pathaostore" id="pathaostore" class="pathaostore form-control" >
             <option value="">Select Store...</option>
             <?php if(isset($pathaostore['data']['data'])): ?>
                 <?php $__currentLoopData = $pathaostore['data']['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $store): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <option value="<?php echo e($store['store_id']); ?>"><?php echo e($store['store_name']); ?></option>
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             <?php endif; ?>
           </select>
        </div>

        <div class="form-group mt-3">
          <label for="pathaocity" class="form-label">City</label>
           <select name="pathaocity" id="pathaocity" class="chosen-select pathaocity form-control" style="width:100%" >
             <option value="">Select City...</option>
             <?php if(isset($pathaocities['data']['data'])): ?>
                 <?php $__currentLoopData = $pathaocities['data']['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <option value="<?php echo e($city['city_id']); ?>"><?php echo e($city['city_name']); ?></option>
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             <?php endif; ?>
           </select>
        </div>

        <div class="form-group mt-3">
          <label class="form-label">Zone</label>
             <select name="pathaozone" id="pathaozone" class="pathaozone chosen-select form-control" style="width:100%"></select>
        </div>

        <div class="form-group mt-3">
          <label class="form-label">Area</label>
             <select name="pathaoarea" id="pathaoarea" class="pathaoarea chosen-select form-control" style="width:100%"></select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="noteModalLabel">Note</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="note_order_id">
        <input type="hidden" id="note_type">

        <div class="form-group">
            <label id="note_label">Note</label>
            <textarea id="note_modal_text" class="form-control" rows="5" placeholder="Write note here..."></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="saveNoteBtn" onclick="saveOrderNote()">Save</button>
      </div>
    </div>
  </div>
</div>

<script>
// These window helpers are defined inline but are safe (no jQuery dependency)
window.showModalSafe = function(id) {
    var el = document.getElementById(id);
    if (!el) return;
    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(el).show();
    } else if (window.$ && $.fn && $.fn.modal) {
        $('#' + id).modal('show');
    }
};

window.hideModalSafe = function(id) {
    var el = document.getElementById(id);
    if (!el) return;
    if (window.bootstrap && bootstrap.Modal) {
        var inst = bootstrap.Modal.getInstance(el) || bootstrap.Modal.getOrCreateInstance(el);
        inst.hide();
    } else if (window.$ && $.fn && $.fn.modal) {
        $('#' + id).modal('hide');
    }
};

window.openNoteModal = function(el) {
    if (!el) return;
    var orderId = el.getAttribute('data-id');
    var type    = el.getAttribute('data-type') || 'order';

    var noteText = '';
    if (type === 'admin') {
        var adminEl = document.querySelector('.admin-note-content-' + orderId);
        noteText = adminEl ? adminEl.innerText : '';
    } else {
        var orderEl = document.querySelector('.order-note-content-' + orderId);
        noteText = orderEl ? orderEl.innerText : '';
    }

    var orderIdInput  = document.getElementById('note_order_id');
    var noteTypeInput = document.getElementById('note_type');
    var noteTextInput = document.getElementById('note_modal_text');
    var titleEl       = document.getElementById('noteModalLabel');
    var labelEl       = document.getElementById('note_label');

    if (orderIdInput) orderIdInput.value = orderId;
    if (noteTypeInput) noteTypeInput.value = type;
    if (noteTextInput) {
        noteTextInput.value = (noteText || '').trim();
        noteTextInput.setAttribute('placeholder', type === 'admin' ? 'Write admin note here...' : 'Write customer order note here...');
    }

    if (titleEl) titleEl.innerText = (type === 'admin') ? 'Admin Note' : 'Order Note (Customer)';
    if (labelEl) labelEl.innerText = (type === 'admin') ? 'Admin Note' : 'Order Note (Customer)';

    window.showModalSafe('noteModal');
};

window.saveOrderNote = function() {
    var orderIdInput  = document.getElementById('note_order_id');
    var noteTypeInput = document.getElementById('note_type');
    var noteTextInput = document.getElementById('note_modal_text');
    var saveBtn       = document.getElementById('saveNoteBtn');

    var orderId = orderIdInput ? orderIdInput.value : '';
    var type    = noteTypeInput ? noteTypeInput.value : 'order';
    var note    = noteTextInput ? noteTextInput.value : '';

    if (!orderId) {
        if (typeof toastr !== 'undefined') toastr.error('Order ID missing');
        return;
    }

    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.innerText = 'Saving...';
    }

    var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : "<?php echo e(csrf_token()); ?>";

    $.ajax({
        url: "<?php echo e(route('admin.order.update_note')); ?>",
        type: "POST",
        data: {
            _token: csrfToken,
            order_id: orderId,
            note_type: type,
            note: note
        },
        success: function(res) {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Save';
            }
            if (res && res.status === 'success') {
                if (typeof toastr !== 'undefined') toastr.success('Note updated successfully');

                var cleanNote = (note || '').trim();

                // 1. Update hidden raw note containers
                var containers = document.querySelectorAll((type === 'admin') ? ('.admin-note-content-' + orderId) : ('.order-note-content-' + orderId));
                containers.forEach(function(c) { c.innerText = cleanNote; });

                // 2. Update desktop buttons
                var targetBtns = document.querySelectorAll('.note-modal-btn[data-id="' + orderId + '"][data-type="' + type + '"]');
                targetBtns.forEach(function(btn) {
                    if (btn.tagName === 'BUTTON') {
                        btn.innerText = cleanNote ? 'View' : 'Add';
                    }
                });

                // 3. Update mobile note banner
                var mobileBanner = document.getElementById('mobile-note-' + orderId);
                var adminEl = document.querySelector('.admin-note-content-' + orderId);
                var orderEl = document.querySelector('.order-note-content-' + orderId);
                var adminN  = adminEl ? adminEl.innerText.trim() : '';
                var orderN  = orderEl ? orderEl.innerText.trim() : '';
                var displayN = adminN || orderN;

                if (mobileBanner) {
                    if (displayN) {
                        var textSpan = mobileBanner.querySelector('.note-text');
                        if (textSpan) textSpan.innerText = displayN;
                        mobileBanner.style.display = '';
                    } else {
                        mobileBanner.style.display = 'none';
                    }
                }

                window.hideModalSafe('noteModal');
            } else {
                if (typeof toastr !== 'undefined') toastr.error((res && res.message) || 'Update failed');
            }
        },
        error: function() {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Save';
            }
            if (typeof toastr !== 'undefined') toastr.error('Something went wrong');
        }
    });
};
</script>

<div class="modal fade" id="fraudCheckModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content" style="border-radius:12px;">
            <div class="modal-header" style="background:#10b981; color:#fff;">
                <h5 class="modal-title">
                    <i class="fe-shield"></i> ফ্রড চেকার রিপোর্ট
                </h5>
                <button type="button" class="btn-close btn-light" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="fraudModalBody" style="min-height:250px;">
                <div class="text-center py-5">
                    <div class="spinner-border text-success" style="width:3rem;height:3rem;"></div>
                    <p class="mt-3 fw-bold">ডাটা লোড হচ্ছে...</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    // Safe number helper
    function toNum(v) {
        if (v === null || v === undefined || v === '') return 0;
        var n = Number(v);
        return isNaN(n) ? 0 : n;
    }

    // buildSummary: Updated to handle New API keys
    function buildSummary(raw) {
        var pathao = raw.pathao || raw.Pathao || raw.pathao_data || raw.pathao || {};
        var redx = raw.redx || raw.RedX || raw.redx_data || raw.redx || {};
        var steadfast = raw.steadfast || raw.Steadfast || raw.steadfast_data || raw.steadfast || {};
        var parceldex = raw.parceldex || raw.ParcelDex || {};
        var paperfly = raw.paperfly || raw.PaperFly || {};

        function getStats(obj) {
            var t = toNum(obj.total_parcel || obj.total || obj.orders || obj.count);
            var s = toNum(obj.success_parcel || obj.success || obj.complete || obj.delivered);
            var c = toNum(obj.cancelled_parcel || obj.cancel || obj.cancelled || obj.failed);
            var r = (obj.success_ratio !== undefined) ? toNum(obj.success_ratio) : (t > 0 ? Math.round((s / t) * 100) : 0);
            return { total: t, success: s, cancel: c, rate: r };
        }

        var p = getStats(pathao);
        var r = getStats(redx);
        var s = getStats(steadfast);
        var pd = getStats(parceldex);
        var pf = getStats(paperfly);

        var total = p.total + r.total + s.total + pd.total + pf.total;
        var success = p.success + r.success + s.success + pd.success + pf.success;
        var cancel = p.cancel + r.cancel + s.cancel + pd.cancel + pf.cancel;

        var rate = 0;
        if (total > 0) rate = Math.round((success / total) * 100);

        return {
            total: total,
            success: success,
            cancel: cancel,
            rate: rate,
            couriers: {
                Pathao: p,
                RedX: r,
                Steadfast: s,
                ParcelDex: pd,
                PaperFly: pf
            }
        };
    }

    // Render HTML for modal from canonical summary (IN BANGLA)
    function loadFraudHtml(data, mobile) {
        if (data.total === 0) {
            return `
            <div class="container-fluid">
                <div class="p-3 mb-3" style="background:#f8f9fa;border-radius:8px;">
                    <h5><i class="fe-phone-call"></i> ${mobile}</h5>
                    <small>সফলতার হার: 0%</small>
                    <span class="badge bg-secondary float-end">কোন তথ্য নেই</span>
                </div>
                <div class="alert alert-light text-center py-3" style="border:1px solid #ddd;">
                    <h5 class="text-muted mb-0">😕 কোনো তথ্য খুঁজে পাওয়া যায়নি</h5>
                    <small>এই কাস্টমারের সম্পর্কে কোনো তথ্য পাওয়া যায়নি। অতিরিক্ত সতর্কতার জন্য নিজের যাচাই করুন।</small>
                </div>
            </div>`;
        }

        var rateText = (data.rate || data.rate === 0) ? (data.rate + '%') : 'N/A';
        
        // Bangla Risk Tags
        var riskTag = '<span class="badge bg-success">নিরাপদ</span>';
        var showWarning = (data.total > 0 && data.rate < 80);
        if (showWarning) { riskTag = '<span class="badge bg-danger">উচ্চ ঝুঁকি</span>'; }

        var courierRows = '';
        Object.entries(data.couriers).forEach(function([name, c]) {
            if(c.total === 0) return;

            var cRateNum = toNum(c.rate);
            var cRate = (c.total === 0) ? 'N/A' : (cRateNum + '%');
            var badgeClass = 'bg-secondary';
            if (c.total === 0) { badgeClass = 'bg-secondary'; }
            else if (cRateNum >= 90) { badgeClass = 'bg-success'; }
            else if (cRateNum >= 70) { badgeClass = 'bg-warning text-dark'; }
            else { badgeClass = 'bg-danger'; }

            courierRows += `
                <tr>
                    <td>${name}</td>
                    <td>${c.total}</td>
                    <td class="text-success">${c.success}</td>
                    <td class="text-danger">${c.cancel}</td>
                    <td><span class="badge ${badgeClass}">${cRate}</span></td>
                </tr>`;
        });

        var warningHtml = '';
        if (showWarning) {
            warningHtml = `<div class="alert alert-danger text-center py-2">⚠️ সতর্কতা: ডেলিভারি হার কম - COD যাচাই করুন অথবা এডভান্স নিন</div>`;
        } else {
            warningHtml = `<div class="text-start mb-3"><small class="text-success">✓ নিরাপদ - কাস্টমারের ডেলিভারি রেকর্ড ভালো।</small></div>`;
        }

        return `
            <div class="container-fluid">
                <div class="p-3 mb-3" style="background:#e8fff3;border-radius:8px;">
                    <h5><i class="fe-phone-call"></i> ${mobile}</h5>
                    <small>সফলতার হার: ${rateText}</small>
                    <span class="float-end">${riskTag}</span>
                </div>
                ${warningHtml}
                <div class="row text-center mb-4">
                    <div class="col-md-3 mb-2">
                        <div class="p-3 text-white" style="background:#6366f1;border-radius:10px;">
                            <h3>${data.total}</h3><span>মোট পার্সেল</span>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="p-3 text-white" style="background:#10b981;border-radius:10px;">
                            <h3>${data.success}</h3><span>ডেলিভারি</span>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="p-3 text-white" style="background:#ef4444;border-radius:10px;">
                            <h3>${data.cancel}</h3><span>বাতিল/রিটার্ন</span>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="p-3 text-white" style="background:#f97316;border-radius:10px;">
                            <h3>${rateText}</h3><span>হার</span>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>কুরিয়ার</th>
                            <th>মোট</th>
                            <th>সফল</th>
                            <th>বাতিল</th>
                            <th>হার</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${courierRows}
                    </tbody>
                </table>
            </div>`;
    }

    $(document).ready(function(){
    $(document).on('click', '.note-modal-btn', function(e) {
        if (typeof window.openNoteModal === 'function') {
            window.openNoteModal(this);
        }
    });

    // checkall
    $(".checkall").on('change',function(){
      $(".checkbox").prop('checked',$(this).is(":checked"));
    });

    // Fraud check → Popup Modal Open
    $(document).on('click', '.fraud-check', function(e){
        e.preventDefault();
        let mobile  = $(this).data('mobile');
        
        if (!mobile) { return toastr.error("No mobile number found"); }

        $("#fraudModalBody").html(`
            <div class="text-center py-5">
                <div class="spinner-border text-success" style="width:3rem;height:3rem;"></div>
                <p class="mt-3 fw-bold">তথ্য যাচাই করা হচ্ছে...</p>
            </div>
        `);

        showModalSafe("fraudCheckModal");

        $.ajax({
            url: "<?php echo e(route('admin.fraud.check')); ?>",
            type: "POST",
            data: { 
                mobile: mobile,
                // আমরা এখানে order_id পাঠাচ্ছি না, কারণ কন্ট্রোলার মোবাইল নম্বর দিয়ে 
                // সব অর্ডার আপডেট করবে।
                _token: "<?php echo e(csrf_token()); ?>" 
            },
            timeout: 60000, // 60 seconds timeout
            beforeSend: function() {
                // Show loading state
                $("#fraudModalBody").html(`
                    <div class="text-center p-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">ফ্রড চেক করা হচ্ছে... অনুগ্রহ করে অপেক্ষা করুন।</p>
                    </div>
                `);
            },
            success: function(res) {
                
                if (res && res.status === "success") {
                    let apiData = {};
                    
                    if(res.data && res.data.data) {
                        apiData = res.data.data;
                    } else if (res.data) {
                        apiData = res.data;
                    }

                    // এখন আমরা পেইজে থাকা ওই মোবাইল নাম্বারের *সব বাটন* খুঁজে বের করব
                    let allBtns = $('.fraud-check[data-mobile="'+mobile+'"]');

                    if(res.data && res.data.is_fraud === true) {
                         $("#fraudModalBody").html(`
                            <div class="alert alert-danger text-center p-5">
                                <h3>⚠️ ফ্রড ডিটেক্টেড!</h3>
                                <p>এই নাম্বারটি ফ্রড তালিকায় রয়েছে।</p>
                            </div>
                         `);
                         
                         // সব বাটন লাল করে দেওয়া
                         allBtns.removeClass('btn-warning text-dark btn-success').addClass('btn-danger').text('ফ্রড (ঝুঁকি)');
                         return;
                    }

                    // Build Summary
                    var summary = buildSummary(apiData);
                    $("#fraudModalBody").html(loadFraudHtml(summary, mobile));

                    // ==========================================
                    // INSTANT BUTTON UPDATE LOGIC (ALL BUTTONS)
                    // ==========================================
                    let r = summary.rate;
                    
                    // আগের ক্লাস রিমুভ
                    allBtns.removeClass('btn-warning text-dark btn-success btn-danger');

                    if(r >= 80) {
                        // Safe
                        allBtns.addClass('btn-success');
                        allBtns.text(r + '% নিরাপদ');
                    } else {
                        // Risk
                        allBtns.addClass('btn-danger');
                        allBtns.text(r + '% ঝুঁকি');
                    }

                    toastr.success('স্ট্যাটাস সফলভাবে সেভ হয়েছে!');

                } else {
                    var msg = (res && res.message) ? res.message : 'No data returned';
                    $("#fraudModalBody").html(`<div class="alert alert-danger text-center p-4">${msg}</div>`);
                }
            },

            error: function(xhr, status, error) {
                console.error('Fraud Check AJAX Error:', {
                    status: status,
                    error: error,
                    response: xhr.responseJSON,
                    statusCode: xhr.status
                });
                
                let errorMessage = 'অনুগ্রহ করে আবার চেষ্টা করুন।';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (status === 'timeout') {
                    errorMessage = 'Request timeout! API server response নেওয়া যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।';
                } else if (status === 'error') {
                    errorMessage = 'Connection error! API server-এ connection করতে পারছে না।';
                } else if (xhr.status === 400) {
                    errorMessage = 'Invalid request! দয়া করে মোবাইল নাম্বার চেক করুন।';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error! দয়া করে admin-কে জানান।';
                } else if (xhr.status === 404) {
                    errorMessage = 'API endpoint not found!';
                }
                
                $("#fraudModalBody").html(`
                    <div class="alert alert-danger text-center p-4">
                        <h5>❌ Error!</h5>
                        <p>${errorMessage}</p>
                        ${xhr.responseJSON && xhr.responseJSON.message ? `<small>${xhr.responseJSON.message}</small>` : ''}
                    </div>
                `);
                
                // Reset button to original state
                let allBtns = $('.fraud-check[data-mobile="'+mobile+'"]');
                allBtns.removeClass('btn-success btn-danger').addClass('btn-warning').text('চেকিং');
                
                toastr.error('Fraud check failed: ' + errorMessage);
            }
        });
    });

    // order assign
    $(document).on('submit', 'form#order_assign', function(e){
        e.preventDefault();
        var url = $(this).attr('action');
        let user_id = $('#user_id').val();

        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids = order.get();

        if(order_ids.length == 0){
            toastr.error('Please Select An Order First !');
            return;
        }

        $.ajax({
           type: 'GET',
           url: url,
           data: { user_id: user_id, order_ids: order_ids },
           success: function(res){
               if(res.status == 'success'){
                   toastr.success(res.message);
                   window.location.reload();
               } else {
                   toastr.error(res.message || 'Failed something wrong');
               }
           },
           error: function(){
               toastr.error('Something went wrong');
           }
        });
    });

    // order status change
    $(document).on('submit', 'form#order_status_form', function(e){
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        var url = $(this).attr('action');
        let order_status = $('#order_status').val();
        var $statusSelect = $('#order_status');
        var $statusError = $('#status_error');
        
        // Clear any previous validation state
        $statusSelect.removeClass('is-invalid is-valid');
        $statusError.hide();

        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids = order.get();

        // Validate orders selected FIRST
        if(order_ids.length == 0){
            toastr.error('Please Select An Order First !');
            return false;
        }
        
        // Validate status selected - check multiple conditions
        var statusValue = String(order_status || '').trim();
        if(!statusValue || statusValue === '' || statusValue === 'null' || statusValue === 'undefined' || statusValue === '0'){
            $statusSelect.addClass('is-invalid');
            $statusError.text('Please select a status').show();
            toastr.error('Please Select A Status First !');
            // Focus on select field and scroll to it
            $statusSelect.focus();
            $('html, body').animate({
                scrollTop: $statusSelect.offset().top - 100
            }, 300);
            return false;
        }
        
        // Additional check - make sure it's a valid number
        if(isNaN(parseInt(statusValue)) || parseInt(statusValue) <= 0){
            $statusSelect.addClass('is-invalid');
            $statusError.text('Please select a valid status').show();
            toastr.error('Please Select A Valid Status !');
            $statusSelect.focus();
            return false;
        }

        // Show loading
        var $form = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        var originalHtml = $submitBtn.html();
        $submitBtn.prop('disabled', true).html('<i class="fe-loader"></i> Updating...');

        $.ajax({
           type: 'GET',
           url: url,
           data: { order_status: order_status, order_ids: order_ids },
           success: function(res){
               if(res.status == 'success'){
                   toastr.success(res.message);
                   $('#changeStatus').modal('hide');
                   setTimeout(function(){
                       window.location.reload();
                   }, 1000);
               } else {
                   toastr.error(res.message || 'Failed something wrong');
                   $submitBtn.prop('disabled', false).html(originalHtml);
               }
           },
           error: function(xhr){
               console.error('Status update error:', xhr);
               var errorMsg = 'Something went wrong';
               
               // Handle Laravel validation errors
               if(xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors){
                   var errors = xhr.responseJSON.errors;
                   if(errors.order_status){
                       $statusSelect.addClass('is-invalid');
                       $statusError.text(errors.order_status[0]).show();
                       errorMsg = errors.order_status[0];
                   } else if(errors.order_ids){
                       errorMsg = errors.order_ids[0];
                   }
               } else if(xhr.responseJSON && xhr.responseJSON.message){
                   errorMsg = xhr.responseJSON.message;
               } else if(xhr.status === 400){
                   errorMsg = 'Bad request. Please check your selection.';
               }
               
               toastr.error(errorMsg);
               $submitBtn.prop('disabled', false).html(originalHtml);
           }
        });
        
        return false;
    });

    // order delete (bulk)
    $(document).on('click', '.order_delete', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids = order.get();

        if(order_ids.length == 0){
            toastr.error('Please Select An Order First !');
            return;
        }

        $.ajax({
           type: 'GET',
           url: url,
           data: { order_ids: order_ids },
           success: function(res){
               if(res.status == 'success'){
                   toastr.success(res.message);
                   window.location.reload();
               } else {
                   toastr.error(res.message || 'Failed something wrong');
               }
           },
           error: function(){
               toastr.error('Something went wrong');
           }
        });
    });

    // multiple print
    $(document).on('click', '.multi_order_print', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids = order.get();

        if(order_ids.length == 0){
            toastr.error('Please Select Atleast One Order!');
            return;
        }
        $.ajax({
           type: 'GET',
           url: url,
           data: { order_ids: order_ids },
           success: function(res){
               if(res.status == 'success'){
                   var myWindow = window.open("", "_blank");
                   myWindow.document.write(res.view);
               } else {
                   toastr.error(res.message || 'Failed something wrong');
               }
           },
           error: function(){
               toastr.error('Something went wrong');
           }
        });
    });

    // label print
    $(document).on('click', '.multi_label_print', function(e){
        e.preventDefault();
        var order_ids = $('input.checkbox:checked').map(function(){ return $(this).val(); }).get();
        if(order_ids.length == 0){ toastr.error('Please Select Atleast One Order!'); return; }
        $.ajax({
            type: 'GET',
            url: $(this).attr('href'),
            data: { order_ids: order_ids, type: 'label' },
            success: function(res){
                if(res.status == 'success'){
                    var w = window.open("","_blank");
                    w.document.write(res.view);
                } else { toastr.error(res.message || 'Failed'); }
            },
            error: function(){ toastr.error('Something went wrong'); }
        });
    });

    // multiple courier
    $(document).on('click', '.multi_order_courier', function(e){
        e.preventDefault();
        var url = $(this).attr('href');
        var order = $('input.checkbox:checked').map(function(){
          return $(this).val();
        });
        var order_ids = order.get();

        if(order_ids.length == 0){
            toastr.error('Please Select An Order First !');
            return;
        }
        
        // Show loading
        var $btn = $(this);
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fe-loader"></i> Sending...');

        $.ajax({
           type: 'GET',
           url: url,
           data: { order_ids: order_ids },
           success: function(res){
               console.log('Courier Response:', res); // Debug log
               
               if(res.status == 'success'){
                    if(res.success && res.success.length > 0){
                        toastr.success('Orders sent to courier successfully!');
                    }
                    if(res.failed && res.failed.length > 0){
                        res.failed.forEach(function(fail){
                            console.error('Failed order:', fail);
                            toastr.warning('Order ' + fail.order_id + ': ' + fail.message);
                        });
                    }
                    // Reload page to show courier information
                    setTimeout(function(){
                        window.location.reload();
                    }, 1000);
               } else {
                    toastr.error(res.message || 'Failed something wrong');
                    $btn.prop('disabled', false).html(originalHtml);
               }
           },
           error: function(xhr){
               console.error('Courier Error:', xhr);
               var errorMsg = 'Something went wrong';
               
               if(xhr.responseJSON){
                   // Check for failed orders with detailed messages
                   if(xhr.responseJSON.failed && xhr.responseJSON.failed.length > 0){
                       xhr.responseJSON.failed.forEach(function(fail){
                           var msg = fail.message || 'Failed to send order';
                           if(fail.status_code === 401){
                               msg = 'Account is not active! Please check your Steadfast account status and API credentials.';
                           } else if(fail.status_code === 403){
                               msg = 'Access forbidden! Please check your API credentials.';
                           } else if(fail.status_code === 404){
                               msg = 'API endpoint not found! Please check the API URL.';
                           }
                           toastr.error('Order ' + fail.order_id + ': ' + msg);
                       });
                   } else if(xhr.responseJSON.message){
                       errorMsg = xhr.responseJSON.message;
                   }
               } else if(xhr.status === 401){
                   errorMsg = 'Account is not active! Please check your Steadfast account status and API credentials.';
               } else if(xhr.status === 403){
                   errorMsg = 'Access forbidden! Please check your API credentials.';
               } else if(xhr.status === 404){
                   errorMsg = 'API endpoint not found! Please check the API URL.';
               }
               
               toastr.error(errorMsg);
               $btn.prop('disabled', false).html(originalHtml);
           }
        });
    });

    // Quick IP Block from order page
    $(document).on('click', '.block-ip-btn', function(e){
        e.preventDefault();
        var $btn = $(this);
        var ip = $btn.data('ip');
        var reason = $btn.data('reason') || 'ফেইক অর্ডার';
        
        if(!ip){
            toastr.error('IP address not found');
            return;
        }
        
        // Disable button and show loading
        $btn.prop('disabled', true);
        var originalHtml = $btn.html();
        $btn.html('<i class="fe-loader"></i> Blocking...');
        
        $.ajax({
            url: "<?php echo e(route('customers.ipblock.quick')); ?>",
            type: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                ip: ip,
                reason: reason
            },
            success: function(res){
                if(res.status === 'success'){
                    toastr.success(res.message || 'IP blocked successfully');
                    // Change button to show blocked state (badge style)
                    $btn.replaceWith('<span class="badge bg-secondary" title="This IP is already blocked"><i class="fe-shield"></i> Blocked</span>');
                } else {
                    toastr.error(res.message || 'Failed to block IP');
                    $btn.prop('disabled', false);
                    $btn.html(originalHtml);
                }
            },
            error: function(xhr){
                var errorMsg = 'Failed to block IP';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
                $btn.prop('disabled', false);
                $btn.html(originalHtml);
            }
        });
    });

    // Pathao Modal Open - Set selected order IDs
    $(document).on('click', '[data-bs-target="#pathao"]', function(e){
        var order = $('input.checkbox:checked').map(function(){
            return $(this).val();
        });
        var order_ids = order.get();
        
        if(order_ids.length == 0){
            toastr.error('Please Select Atleast One Order First!');
            e.preventDefault();
            return false;
        }
        
        $('#pathao_order_ids').val(order_ids.join(','));
    });

    // Pathao City Change - Load Zones
    $(document).on('change', '#pathaocity', function(){
        var cityId = $(this).val();
        if(!cityId){
            $('#pathaozone').html('<option value="">Select Zone...</option>');
            $('#pathaoarea').html('<option value="">Select Area...</option>');
            return;
        }
        
        $.ajax({
            url: "<?php echo e(route('pathaocity')); ?>",
            type: "GET",
            data: { city_id: cityId },
            success: function(res){
                var options = '<option value="">Select Zone...</option>';
                if(res && res.data && res.data.data && res.data.data.length > 0){
                    $.each(res.data.data, function(key, zone){
                        options += '<option value="' + zone.zone_id + '">' + zone.zone_name + '</option>';
                    });
                } else {
                    toastr.warning('No zones found for this city');
                }
                $('#pathaozone').html(options);
                $('#pathaoarea').html('<option value="">Select Area...</option>');
            },
            error: function(xhr){
                var errorMsg = 'Failed to load zones';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
                $('#pathaozone').html('<option value="">Select Zone...</option>');
                $('#pathaoarea').html('<option value="">Select Area...</option>');
            }
        });
    });

    // Pathao Zone Change - Load Areas
    $(document).on('change', '#pathaozone', function(){
        var zoneId = $(this).val();
        if(!zoneId){
            $('#pathaoarea').html('<option value="">Select Area...</option>');
            return;
        }
        
        $.ajax({
            url: "<?php echo e(route('pathaozone')); ?>",
            type: "GET",
            data: { zone_id: zoneId },
            success: function(res){
                var options = '<option value="">Select Area...</option>';
                if(res && res.data && res.data.data && res.data.data.length > 0){
                    $.each(res.data.data, function(key, area){
                        options += '<option value="' + area.area_id + '">' + area.area_name + '</option>';
                    });
                } else {
                    toastr.warning('No areas found for this zone');
                }
                $('#pathaoarea').html(options);
            },
            error: function(xhr){
                var errorMsg = 'Failed to load areas';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
                $('#pathaoarea').html('<option value="">Select Area...</option>');
            }
        });
    });

    // Pathao Form Submit
    $(document).on('submit', '#order_sendto_pathao', function(e){
        e.preventDefault();
        
        var orderIds = $('#pathao_order_ids').val();
        if(!orderIds){
            toastr.error('Please select orders first');
            return;
        }
        
        var formData = $(this).serialize();
        formData += '&order_ids=' + orderIds.split(',').map(function(id){ return id.trim(); }).join(',');
        
        // Validate required fields
        if(!$('#pathaostore').val() || !$('#pathaocity').val() || !$('#pathaozone').val() || !$('#pathaoarea').val()){
            toastr.error('Please fill all required fields (Store, City, Zone, Area)');
            return;
        }
        
        $.ajax({
            url: $(this).attr('action'),
            type: "POST",
            data: formData,
            success: function(res){
                if(res.status === 'success'){
                    var successCount = res.result.success ? res.result.success.length : 0;
                    var failedCount = res.result.failed ? res.result.failed.length : 0;
                    
                    if(successCount > 0){
                        toastr.success(successCount + ' order(s) sent to Pathao successfully');
                    }
                    if(failedCount > 0){
                        toastr.warning(failedCount + ' order(s) failed to send');
                    }
                    
                    $('#pathao').modal('hide');
                    setTimeout(function(){
                        window.location.reload();
                    }, 1500);
                } else {
                    toastr.error(res.message || 'Failed to send orders');
                }
            },
            error: function(xhr){
                var errorMsg = 'Failed to send orders';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    });

    // Mobile Copy to Clipboard
    window.copyToClipboard = function(text) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function() {
                toastr.success('মোবাইল নাম্বার কপি হয়েছে: ' + text);
            });
        } else {
            var textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                toastr.success('মোবাইল নাম্বার কপি হয়েছে: ' + text);
            } catch (err) {
                toastr.error('কপি করা সম্ভব হয়নি');
            }
            document.body.removeChild(textArea);
        }
    };

    // Mobile bulk selection sync & dock toggle
    function syncMobileOrderSelections() {
        var count = $('input.checkbox:checked').length;
        $('#mobileSelectedCount').text(count);
        if (count > 0) {
            $('#mobileActionDock').addClass('active');
        } else {
            $('#mobileActionDock').removeClass('active');
        }
    }

    $(document).on('change', 'input.checkbox', function() {
        syncMobileOrderSelections();
    });

    $(document).on('change', '.checkall', function() {
        $('input.checkbox').prop('checked', $(this).is(':checked'));
        syncMobileOrderSelections();
    });

    $(document).on('click', '#mobileClearSelectionBtn', function() {
        $('input.checkbox').prop('checked', false);
        $('.checkall').prop('checked', false);
        syncMobileOrderSelections();
    });

});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backEnd.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u979543614/domains/autonstylebd.com/public_html/resources/views/backEnd/order/index.blade.php ENDPATH**/ ?>