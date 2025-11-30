<!DOCTYPE html>
<html lang="ar" dir="rtl">

<body>
    <h2>رسالة من نموذج التواصل</h2>
    <p><strong>الاسم:</strong> <?php echo e($details['name']); ?></p>
    <p><strong>الإيميل:</strong> <?php echo e($details['email']); ?></p>
    <p><strong>الموضوع:</strong> <?php echo e($details['subject']); ?></p>
    <p><strong>الرسالة:</strong></p>
    <p><?php echo e($details['message']); ?></p>
</body>

</html><?php /**PATH /home/kyaniweb/shagertk.kyani-web.com/public_html/shagertk_project/resources/views/emails/contact.blade.php ENDPATH**/ ?>