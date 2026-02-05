<div id="lewechatfans-overlay" style="display: none;">
    <div class="lewechatfans-modal">
        <div class="lewechatfans-close">×</div>
        <div class="lewechatfans-content">
            <div class="lewechatfans-qrcode">
                <?php if (!empty($this->options['qrcode_url'])): ?>
                    <img src="<?php echo esc_url($this->options['qrcode_url']); ?>" alt="微信公众号二维码" />
                <?php else: ?>
                    <p>请在后台设置中上传公众号二维码</p>
                <?php endif; ?>
            </div>
            <div class="lewechatfans-form">
                <p>请关注公众号，发送"<?php echo esc_html($this->options['prompt_text']); ?>"获取验证码</p>
                <div class="lewechatfans-input-group">
                    <input type="text" id="lewechatfans-code" placeholder="<?php echo esc_attr($this->options['prompt_text']); ?>" />
                    <button type="button" id="lewechatfans-submit">解锁阅读</button>
                </div>
            </div>
        </div>
    </div>
</div> 