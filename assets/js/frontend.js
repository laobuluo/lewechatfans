jQuery(document).ready(function($) {
    let overlayShown = false;
    const overlay = $('#lewechatfans-overlay');
    const closeBtn = $('.lewechatfans-close');
    const submitBtn = $('#lewechatfans-submit');
    const codeInput = $('#lewechatfans-code');

    // 显示遮罩层
    function showOverlay() {
        if (!overlayShown) {
            overlay.fadeIn();
            overlayShown = true;
            // 禁用页面滚动
            $('body').addClass('lewechatfans-active');
            
            // 确保遮罩层覆盖整个视口
            overlay.css({
                'width': '100vw',
                'height': '100vh',
                'position': 'fixed',
                'top': '0',
                'left': '0'
            });
        }
    }

    // 隐藏遮罩层
    function hideOverlay() {
        overlay.fadeOut();
        overlayShown = false;
        // 恢复页面滚动
        $('body').removeClass('lewechatfans-active');
        
        // 设置定时器，在指定时间后再次显示遮罩
        setTimeout(showOverlay, leWeChatFans.popupDelay);
    }

    // 验证码验证
    function verifyCode() {
        const inputCode = codeInput.val().trim();
        if (inputCode === leWeChatFans.verificationCode) {
            // 验证成功，移除遮罩层
            overlay.remove();
            $('body').removeClass('lewechatfans-active');
            // 存储验证状态到本地存储
            localStorage.setItem('lewechatfans_verified', 'true');
        } else {
            alert('验证码错误，请重试！');
        }
    }

    // 检查是否已经验证过
    if (localStorage.getItem('lewechatfans_verified') !== 'true') {
        // 设置定时器，延迟显示遮罩层
        setTimeout(showOverlay, leWeChatFans.popupDelay);
    }

    // 绑定事件
    closeBtn.on('click', hideOverlay);
    submitBtn.on('click', verifyCode);
    codeInput.on('keypress', function(e) {
        if (e.which === 13) {
            verifyCode();
        }
    });

    // 防止页面滚动穿透
    overlay.on('touchmove', function(e) {
        e.preventDefault();
    });
}); 