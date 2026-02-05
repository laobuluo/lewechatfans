<div class="wrap">
    <h1>LeWeChatFans 设置</h1>
    <p>WordPress 自动弹出公众号引流私域插件。<a href="https://www.lezaiyun.com/933.html" target="_blank">插件介绍</a>（公众号：<span style="color: red;">老蒋朋友圈</span>）</p>

    <form method="post" action="" enctype="multipart/form-data">
        <table class="form-table">
            <tr>
                <th scope="row">启用插件</th>
                <td>
                    <label>
                        <input type="checkbox" name="enabled" value="1" <?php checked(1, $this->options['enabled']); ?> />
                        启用插件
                    </label>
                </td>
            </tr>
            <tr>
                <th scope="row">公众号二维码</th>
                <td>
                    <div class="qrcode-preview" style="margin-bottom: 10px;">
                        <?php if (!empty($this->options['qrcode_url'])): ?>
                            <img src="<?php echo esc_url($this->options['qrcode_url']); ?>" style="max-width: 200px; height: auto;" />
                        <?php endif; ?>
                    </div>
                    <input type="text" name="qrcode_url" id="qrcode_url" value="<?php echo esc_attr($this->options['qrcode_url']); ?>" class="regular-text" />
                    <button type="button" class="button" id="upload_qrcode_button">从媒体库选择</button>
                    <p class="description">输入二维码图片URL或从媒体库选择，建议尺寸200x200像素</p>
                   
                </td>
            </tr>
            <tr>
                <th scope="row">验证码</th>
                <td>
                    <input type="text" name="verification_code" value="<?php echo esc_attr($this->options['verification_code']); ?>" class="regular-text" />
                    <p class="description">设置验证码，默认为123456，我们需要配合公众号自动回复文本与之对应</p>
                </td>
            </tr>
            <tr>
                <th scope="row">提示文字</th>
                <td>
                    <input type="text" name="prompt_text" value="<?php echo esc_attr($this->options['prompt_text']); ?>" class="regular-text" />
                    <p class="description">设置前端显示的提示文字，默认为"解锁码"</p>
                </td>
            </tr>
            <tr>
                <th scope="row">弹出延迟</th>
                <td>
                    <input type="number" name="popup_delay" value="<?php echo esc_attr($this->options['popup_delay']); ?>" class="small-text" min="0" />
                    <p class="description">设置几秒后自动弹出遮罩层，默认为3秒</p>
                </td>
            </tr>
            <tr>
                <th scope="row">排除分类</th>
                <td>
                    <input type="text" name="excluded_categories" value="<?php echo esc_attr($this->options['excluded_categories']); ?>" class="regular-text" />
                    <p class="description">输入要排除的分类ID，多个ID用英文逗号分隔</p>
                </td>
            </tr>
            <tr>
                <th scope="row">排除文章</th>
                <td>
                    <input type="text" name="excluded_posts" value="<?php echo esc_attr($this->options['excluded_posts']); ?>" class="regular-text" />
                    <p class="description">输入要排除的文章ID，多个ID用英文逗号分隔</p>
                </td>
            </tr>
            <tr>
                <th scope="row">排除文章类型</th>
                <td>
                    <input type="text" name="excluded_post_types" value="<?php echo esc_attr($this->options['excluded_post_types']); ?>" class="regular-text" />
                    <p class="description">输入要排除的文章类型，多个类型用英文逗号分隔</p>
                </td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>
</div> 