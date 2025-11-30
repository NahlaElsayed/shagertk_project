<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>طلب جديد من مستخدم</title>
</head>

<body>
    <h2>طلب انضمام للعائلة</h2>
    <p><strong>الاسم:</strong> <?php echo e($activity->user_name); ?></p>
    <p><strong>الايميل:</strong> <?php echo e($activity->user_email); ?></p>
    <p><strong>رقم الجوال:</strong> <?php echo e($activity->user_phone); ?></p>
    <p><strong>اسم العائلة / القبيلة:</strong> <?php echo e($activity->family_name); ?></p>
    <p><strong>سبب طلب الانضمام :</strong></p>
    <p><?php echo e($activity->user_message); ?></p>
    <p><strong>تاريخ الميلاد:</strong> <?php echo e($activity->birth_date); ?></p>
    <p><strong>الحالة الاجتماعية:</strong> <?php echo e($activity->social_status); ?></p>
    <p><strong>الوظيفة:</strong> <?php echo e($activity->job); ?></p>
    <p><strong>الحالة الحالية للنشاط:</strong> <?php echo e($activity->status); ?></p>

</body>

</html><?php /**PATH /home/kyaniweb/shagertk.kyani-web.com/public_html/shagertk_project/resources/views/emails/request.blade.php ENDPATH**/ ?>