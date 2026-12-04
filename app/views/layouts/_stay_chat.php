<?php $chatAiEnabled = OpenAiStayChat::fromConfig() !== null; ?>
<div class="stay-chat" data-stay-chat data-url="<?= e(app_url('/index.php?page=stay_chat')) ?>"
     data-csrf="<?= e(csrf_token()) ?>" data-hotel-id="<?= (int)($ks['id'] ?? 0) ?>" hidden>
  <button type="button" class="stay-chat__launch" aria-controls="stay-chat-panel" aria-expanded="false">
    <i class="bi bi-chat-dots" aria-hidden="true"></i> Tư vấn lưu trú
  </button>
  <section id="stay-chat-panel" class="stay-chat__panel" aria-labelledby="stay-chat-heading" hidden>
    <div class="stay-chat__heading">
      <div class="stay-chat__title">
        <h2 id="stay-chat-heading">Tư vấn lưu trú</h2>
        <span class="stay-chat__mode" role="status"><?= $chatAiEnabled ? 'Trợ lý AI' : 'Tra cứu tự động' ?></span>
      </div>
      <button type="button" class="stay-chat__reset">Tìm mới</button>
      <button type="button" class="stay-chat__close" aria-label="Đóng cửa sổ tư vấn">×</button>
    </div>
    <div class="stay-chat__log" role="log" aria-live="polite" aria-label="Hội thoại">
      <p class="stay-chat__message"><?= e(StayAdvisor::WELCOME) ?></p>
    </div>
    <div class="stay-chat__prompts" aria-label="Câu hỏi gợi ý">
      <button type="button">Homestay gần Cù lao An Bình</button>
      <button type="button">Khách sạn dưới 500k</button>
      <button type="button">Thông tin liên hệ khách sạn</button>
    </div>
    <div>
      <form class="stay-chat__form">
        <label for="stay-chat-input" class="visually-hidden">Câu hỏi tư vấn</label>
        <input id="stay-chat-input" type="text" name="message" class="form-control" placeholder="Nhập câu hỏi…" maxlength="500" autocomplete="off" required>
        <button type="submit" class="btn btn-primary">Gửi</button>
      </form>
      <?php if ($chatAiEnabled): ?>
        <p class="stay-chat__privacy">Tin nhắn được xử lý qua OpenAI. Vui lòng giữ riêng mật khẩu và mã xác minh.</p>
      <?php endif; ?>
    </div>
  </section>
</div>
