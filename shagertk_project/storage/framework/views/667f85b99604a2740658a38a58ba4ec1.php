<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>تقرير الإحصائيات</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            direction: rtl;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h2>تقرير الإحصائيات</h2>
    <table>
        <thead>
            <tr>
                <th>المعرف</th>
                <th>النوع</th>
                <th>القيمة</th>
                <th>تاريخ الإنشاء</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($report->id); ?></td>
                <td><?php echo e($report->type); ?></td>
                <td><?php echo e($report->value); ?></td>
                <td><?php echo e($report->created_at->format('Y-m-d')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>

</html><?php /**PATH /home/kyaniweb/shagertk.kyani-web.com/public_html/shagertk_project/resources/views/reports/analytics.blade.php ENDPATH**/ ?>