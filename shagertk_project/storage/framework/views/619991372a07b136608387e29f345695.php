<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>طلب جديد من مستخدم</title>
</head>

<body>
    <h2>طلب إنشاء شجرة جديد</h2>
    <p><strong>الاسم:</strong> <?php echo e($activity->user_name); ?></p>
    <p><strong>الإيميل:</strong> <?php echo e($activity->user_email); ?></p>
    <p><strong>رقم الجوال:</strong> <?php echo e($activity->user_phone); ?></p>
    <p><strong>اسم العائلة / القبيلة:</strong> <?php echo e($activity->family_name); ?></p>
    <p><strong>نبذة عن العائلة:</strong></p>
    <p><?php echo e($activity->user_message); ?></p>
    <p><strong>الحالة الحالية للنشاط:</strong> <?php echo e($activity->status); ?></p>

</body>

</html><?php /**PATH /home/kyaniweb/shagertk.kyani-web.com/public_html/shagertk_project/resources/views/emails/activity.blade.php ENDPATH**/ ?>