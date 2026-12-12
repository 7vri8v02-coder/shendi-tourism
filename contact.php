<?php include 'includes/header.php'; ?>

<section class="section container">
    <h2 class="section-title">تواصل معنا</h2>
    <div
        style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        <p style="text-align: center; margin-bottom: 30px;">يسعدنا سماع آرائكم واستفساراتكم حول مدينة شندي.</p>

        <form action="#" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            <div>
                <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">الاسم</label>
                <input type="text" id="name" name="name"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            <div>
                <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">البريد
                    الإلكتروني</label>
                <input type="email" id="email" name="email"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            <div>
                <label for="message"
                    style="display: block; margin-bottom: 5px; font-weight: bold;">الرسالة</label>
                <textarea id="message" name="message" rows="5"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;"
                    required></textarea>
            </div>
            <button type="submit" class="btn"
                style="border: none; cursor: pointer; font-size: 1rem;">إرسال</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
