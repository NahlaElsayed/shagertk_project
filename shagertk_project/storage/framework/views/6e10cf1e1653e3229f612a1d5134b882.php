<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>طلب مراسلة جديد من مستخدم</title>
</head>

<body>
    <h2>طلب مراسلة جديد :</h2>
    <p><strong>الاسم:</strong> <?php echo e($activity->user_name); ?></p>
    <p><strong>رقم الجوال:</strong> <?php echo e($activity->user_phone); ?></p>
    <p><strong>اسم العائلة / القبيلة:</strong> <?php echo e($activity->family_name); ?></p>
    <p><strong>سبب طلب المراسلة :</strong></p>
    <p><?php echo e($activity->user_message); ?></p>

</body>

</html><?php /**PATH /home/kyaniweb/shagertk.kyani-web.com/public_html/shagertk_project/resources/views/emails/user_contact.blade.php ENDPATH**/ ?>