<?php /*a:7:{s:64:"D:\system\phpEnv\www\heyue.com\template\cms\default\product.html";i:1751504910;s:61:"D:\system\phpEnv\www\heyue.com\template\cms\default\base.html";i:1751504910;s:66:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\head.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\nav.html";i:1751504910;s:70:"D:\system\phpEnv\www\heyue.com\template\cms\default\user\userinfo.html";i:1751504910;s:69:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\comment.html";i:1751504910;s:66:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\foot.html";i:1751504910;}*/ ?>
<!DOCTYPE html>
<html lang="zh-Hans">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="Cache-Control" content="no-transform" />
  <meta http-equiv="Content-Language" content="zh-CN" />
  <meta
    name="viewport"
    content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
  />
  <link rel="icon" href="" type="image/x-icon" />
  <link rel="shortcut icon" href="" type="image/x-icon" />
  <meta name="keywords" content="<?php echo $bd['sitekeywords']; ?>" />
  <meta name="description" content="<?php echo $bd['sitedescription']; ?> " />
  <title><?php echo $bd['sitetitle']; ?></title>
  <link
    rel="stylesheet"
    rev="stylesheet"
    href="/template/cms/default/bootstrap/bootstrap.min.css"
    type="text/css"
    media="all"
  />
  <link
    rel="stylesheet"
    href="/template/cms/default/css/font-awesome.min.css"
    media="screen"
    type="text/css"
  />
  <link
    rel="stylesheet"
    href="/assets/libs/layui/css/layui.css"
    media="screen"
    type="text/css"
  />
  <link
    rel="stylesheet"
    rev="stylesheet"
    href="/template/cms/default/css/style.css"
    type="text/css"
    media="all"
  />
  <script
    src="/template/cms/default/js/jquery-2.2.4.min.js"
    type="text/javascript"
  ></script>
  <script src="/assets/libs/layui/layui.js" type="text/javascript"></script>
  <script type="text/javascript">
    window.Config = <?php echo json_encode((isset($config) && ($config !== '')?$config:"")); ?>;
  </script>
</head>

<!--[if lte IE 8]>
    <div id="browse">
        您正在使用的浏览器版本过低，请<a
            href="http://browsehappy.com/"
            target="_blank"
            ><strong>升级您的浏览器</strong></a
        >，获得最佳的浏览体验！
    </div>
<![endif]-->
<header class="header opaque">
    <div id="navBox" class="header-nav menu" data-type="index">
        <div class="container nav-content d-flex justify-content-between">
            <div class="logobox">
                <h1 class="logo">
                    <a href="<?php echo url('/'); ?>" title="<?php echo $bd['sitetitle']; ?>">
                        <img class="logoa" src="<?php echo $bd['sitelogo']; ?>" alt="<?php echo $bd['sitetitle']; ?>">
                        <img class="logob" src="<?php echo $bd['logo2']; ?>" alt="<?php echo $bd['sitetitle']; ?>"><?php echo $bd['sitetitle']; ?></a>
                </h1>
            </div>

            <div class="navbar-light d-flex align-items-center">
                <ul class="navbar">
                    <li <?php if($sort['tcode']===0): ?>class="active" <?php endif; ?>><a href="<?php echo url('/'); ?>"><?php echo __('Home'); ?></a>
                    </li>
                    <?php $__glzoJwFB4q__ = \app\index\model\cms\ContentSort::navList(0,"",""); if(is_array($__glzoJwFB4q__) || $__glzoJwFB4q__ instanceof \think\Collection || $__glzoJwFB4q__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__glzoJwFB4q__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
                    <li class="<?php if($sort['tcode']==$nav['scode']): ?> active <?php endif; ?>">
                        <a href="<?php echo $nav['link']; ?>"><?php echo $nav['name']; ?></a>
                        <ul>
                            <?php $__vQwLp9YSKf__ = \app\index\model\cms\ContentSort::navList($nav['scode'],"",""); if(is_array($__vQwLp9YSKf__) || $__vQwLp9YSKf__ instanceof \think\Collection || $__vQwLp9YSKf__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__vQwLp9YSKf__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
                            <li><a href="<?php echo $nav['link']; ?>"><?php echo $nav['name']; ?></a></li>
                            <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__vQwLp9YSKf__; ?>
                        </ul>
                    </li>
                    <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__glzoJwFB4q__; ?>
                </ul>
                <div class="sbtn">
                    <i class="fa fa-search"></i>
                </div>

                <li class="dropdown navbar-userinfo">
  <?php if($user): ?>
  <a
    href="<?php echo url('/user/index'); ?>"
    class="dropdown-toggle"
    role="button"
    data-toggle="dropdown"
    aria-expanded="false"
  >
    <span class="avatar-img pull-left">
      <img
        src="<?php echo htmlentities((string) full_url($user['avatar'])); ?>"
        style="width: 20px; height: 20px; border-radius: 50%"
        alt=""
      />
    </span>
    <span class="pull-left ml-2">
      <?php echo htmlentities((string) $user['nickname']); ?>
      <b class="caret"></b>
    </span>
  </a>
  <?php else: ?>
  <a href="<?php echo url('/user/login'); ?>" class="login-btn">登录</a>
  <a href="<?php echo url('/user/login', ['tab' => 'register']); ?>" class="login-btn">
    注册
  </a>
  <?php endif; ?>
  <ul class="dropdown-menu dropdown-menu-right">
    <?php if($user): ?>
    <li>
      <a href="<?php echo url('/user/index'); ?>">
        <i class="fa fa-user fa-fw"></i>
        会员中心
      </a>
    </li>

    <li>
      <a href="<?php echo url('/user/logout'); ?>">
        <i class="fa fa-sign-out fa-fw"></i>
        退出
      </a>
    </li>
    <?php else: ?>
    <li>
      <a href="<?php echo url('/user/login'); ?>">
        <i class="fa fa-sign-in fa-fw"></i>
        登录
      </a>
    </li>
    <li>
      <a href="<?php echo url('index/user/register'); ?>">
        <i class="fa fa-user-o fa-fw"></i>
        注册
      </a>
    </li>
    <?php endif; ?>
  </ul>
</li>


            </div>
        </div>
    </div>
    <div class="searchBox">
        <div class="search-pup">
            <form method="get" name="searchform" class="dropdown search-form"
                action="<?php echo $bd['scaction']; ?>">
                <input class="search-input" name="keyword" style="color: #333"
                    placeholder="<?php echo __('Please enter keywords'); ?>" type="text">
                <button><i class="fa fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="moble">
        <a class="moble-bars" id="btn-bars"><i class="fa fa-bars nav-btn"></i></a>
    </div>

</header>

<div class="container">
  <div class="main w1200">
    <div class="article w1">
      <div class="archive-top">
        <div class="archive-title">
          <h1 itemprop="headline"><?php echo $content['title']; ?></h1>
          <span></span>
        </div>
      </div>
      <p><?php echo __('Position'); ?>：<?php echo \app\index\model\cms\ContentSort::positionHtml(['scode'=>$sort['scode'],'separator'=>'>>','separatoricon'=>'','indextext'=>'','indexicon'=>'']); ?></p>
      <div class="article-box">
        <header class="article-top">
          <div class="article-mt">
            <span>
              <i class="fa fa-list-alt"></i>
              <?php $__Aaf2JoUGIl__ = \app\index\model\cms\ContentSort::getMultSort($sort['scode']);if(is_array($__Aaf2JoUGIl__) || $__Aaf2JoUGIl__ instanceof \think\Collection || $__Aaf2JoUGIl__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__Aaf2JoUGIl__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sort): $mod = ($i % 2 );++$i;?>
              <a href="<?php echo $sort['link']; ?>"><?php echo $sort['name']; ?></a>
              <?php endforeach; endif; else: echo "" ;endif; unset($sort);$sort=$listsort; ?>
            </span>
            <span>
              <i class="fa fa-user"></i>
              <?php echo $content['author']; ?>
            </span>
            <span>
              <i class="fa fa-clock-o"></i>
              <?php echo $content['date']; ?>
            </span>
            <span>
              <i class="fa fa-eye"></i>
              <?php echo $content['visits']; ?>
            </span>
          </div>
        </header>
        <article class="article-main"><?php echo $content['content']; ?></article>
      </div>
      <div class="prev"><?php echo __('Previous'); ?>：<?php echo $content['precontent']; ?></div>
      <div class="next"><?php echo __('Next'); ?>：<?php echo $content['nextcontent']; ?></div>
    </div>

    <!-- 评论 -->
    <?php if(get_sys_config('commentstatus')): ?>
<div class="shadow-sm p-3 my-5 bg-white rounded">
    <!-- 发表评论 -->
    <h4><?php echo __('PublishComment'); ?></h4>
    <form class="my-4" data-action="<?php echo url('/comment/add'); ?>">
        <div class="form-group">
            <textarea
                name="comment"
                id="comment"
                class="form-control"
                placeholder="<?php echo __('PleaseEnterCommentContent'); ?>"></textarea>
        </div>

        <?php if(get_sys_config('commentcodestatus')): ?>
        <div class="form-group">
            <div class="row">
                <div class="col-6 col-md-3">
                    <input
                        type="text"
                        name="captcha"
                        required
                        id="captcha"
                        class="form-control"
                        placeholder="<?php echo __('PleaseEnterVerificationCode'); ?>" />
                </div>
                <div class="col-6 col-md-3">
                    <img title="<?php echo __('ClickRefresh'); ?>" class="codeimg" style="height: 33px" />
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-group">
            <button type="button" class="btn-submit btn btn-primary mb-2">
                <!-- 提交评论 -->
                <?php echo __('SubmitComment'); ?>
            </button>
        </div>
    </form>

    <!-- 评论记录 -->
    <h4><?php echo __('CommentRecord'); ?></h4>
    <a name="comment"></a>
    <?php $__8OfliCPg6G__ = (new \app\index\model\cms\MemberComment())->getComment($content['id'],0,15,'a.id desc',true,0);$__8OfliCPg6G__data__ = $__8OfliCPg6G__["data"];$page = $__8OfliCPg6G__["page"];if(is_array($__8OfliCPg6G__data__) || $__8OfliCPg6G__data__ instanceof \think\Collection || $__8OfliCPg6G__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__8OfliCPg6G__data__;if( count($__LIST__)==0 ) : echo "暂无数据~" ;else: foreach($__LIST__ as $key=>$comment): $mod = ($i % 2 );++$i;?>
    <div class="media border-bottom pb-3 pt-3">
        <img class="mr-3" src="<?php echo $comment['avatar']; ?>" style="height: 25px" />
        <div class="media-body">
            <h6 class="mt-0">
                <strong><?php echo $comment['nickname']; ?></strong>
                <small style="color: #999"><?php echo $comment['date']; ?></small>
            </h6>
            <p>
                <?php echo $comment['comment']; ?>
                <span
                    class="badge badge-light text-secondary font-weight-normal replybtn"
                    data-action="<?php echo $comment['replyaction']; ?>">
                    <!-- 回复 -->
                    <?php echo __('Reply'); ?>
                </span>
            </p>

            <?php $__uTBedv3naP__ = (new \app\index\model\cms\MemberComment())->getComment($content["id"],$comment["id"],15,'a.id desc',false,0);$__uTBedv3naP__data__ = $__uTBedv3naP__["data"];if(is_array($__uTBedv3naP__data__) || $__uTBedv3naP__data__ instanceof \think\Collection || $__uTBedv3naP__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__uTBedv3naP__data__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$commentsub): $mod = ($i % 2 );++$i;?>
            <!-- 调用子评论 -->
            <div class="media mt-3 border-top-dashed pt-3">
                <img class="mr-3" src="<?php echo $commentsub['headpic']; ?>" style="height: 25px" />
                <div class="media-body">
                    <h6 class="mt-0">
                        <strong><?php echo $commentsub['nickname']; ?></strong>
                        <small style="color: #999"><?php echo $commentsub['date']; ?></small>
                    </h6>
                    <p>
                        @<?php echo $commentsub['pnickname']; ?> <?php echo $commentsub['comment']; ?>
                        <span
                            class="badge badge-light text-secondary font-weight-normal replybtn"
                            data-action="<?php echo $commentsub['replyaction']; ?>">
                            <!-- 回复 -->
                            <?php echo __('Reply'); ?>
                        </span>
                    </p>
                </div>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; ?>
        </div>
    </div>
    <?php endforeach; endif; else: echo "暂无数据~" ;endif; ?>

    <!-- 分页 -->
    <div class="text-center pt-5"><?php echo $page['bar']; ?></div>
</div>

<!-- 评论回复弹框 -->
<div class="modal" tabindex="-1" role="dialog" id="reply">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- 回复评论 -->
                <h5 class="modal-title"><?php echo __('ReplyComment'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form onsubmit="return submitcomment(this);" data-action="" id="replyform">
                <div class="modal-body">
                    <div class="form-group">
                        <textarea
                            name="comment"
                            id="comment"
                            class="form-control"
                            placeholder="<?php echo __('PleaseEnterCommentContent'); ?>"></textarea>
                    </div>
                    <?php if(get_sys_config('commentcodestatus')): ?>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-6">
                                <input
                                    type="text"
                                    name="captcha"
                                    required
                                    id="captcha"
                                    class="form-control"
                                    placeholder="<?php echo __('PleaseEnterVerificationCode'); ?>" />
                            </div>
                            <div class="col-6">
                                <img title="<?php echo __('ClickRefresh'); ?>" class="codeimg" style="height: 33px" />
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo __('Close'); ?></button>
                    <button type="button" class="btn btn-primary btn-submit"><?php echo __('SubmitComment'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    layui.use(function () {
        var layer = layui.layer;

        //评论回复弹框
        $(".replybtn").on("click", function () {
            var url = $(this).data("action");
            $("#reply").modal("show");
            $("#replyform").data("action", url);
        });

        $(".btn-submit").on("click", function () {
            submitcomment($(this).parents("form"));
        });

        //提交评论
        function submitcomment(obj) {
            var url = $(obj).data("action");
            var comment = $(obj).find("#comment").val();
            var captcha = $(obj).find("#captcha").val();
            var captchaId = $(obj).find("img.codeimg").data("id");
            var loadIndex = layer.load(0);
            $.ajax({
                type: "POST",
                url: url,
                dataType: "json",
                data: {
                    comment: comment,
                    captcha: captcha,
                    captcha_id: captchaId,
                    contentid: "<?php echo $content['id']; ?>",
                },
                success: function (response, status) {
                    layer.close(loadIndex);
                    if (response.code === undefined) {
                        layer.msg(__("ReturnDataAbnormal"));
                        return false;
                    }

                    if (response.code == 1) {
                        layer.msg(
                            response.msg,
                            {
                                icon: 1,
                            },
                            function () {
                                $(obj)[0].reset();
                                $(".modal").modal("hide");
                                window.location.reload();
                            }
                        );
                    } else {
                        if (response.url != "") {
                            layer.confirm(
                                response.msg,
                                {
                                    icon: 2,
                                },
                                function () {
                                    location.href = response.url;
                                }
                            );
                        } else {
                            layer.msg(response.msg);
                            $(".codeimg").click(); //更新验证码
                        }
                    }
                },
                error: function (xhr, status, error) {
                    layer.close(loadIndex);
                    layer.msg(__("ReturnDataAbnormal"));
                },
            });
            return false;
        }
    });
</script>
<?php endif; ?>

  </div>
</div>

<script>
  $(".header").removeClass("opaque").addClass("noOpaque");
</script>

<footer class="footer">
    <div class="sidebar">
        <div class="widget widget-tie social anim fadeInLeft">
            <div class="addBox">
                <span class="tel">
                    <i class="fa fa-phone-square"></i>
                    <a href="tel:<?php echo $bd['companyphone']; ?>"><?php echo $bd['companyphone']; ?></a>
                </span>
                <span class="add"><?php echo __('Address'); ?>：<?php echo $bd['companyaddress']; ?></span>
                <span>
                    <?php echo __('Phone'); ?>：
                    <a href="tel:<?php echo $bd['companymobile']; ?>"><?php echo $bd['companymobile']; ?></a>
                </span>
                <span>
                    <?php echo __('Email'); ?>：
                    <a href="tel:<?php echo $bd['companyemail']; ?>"><?php echo $bd['companyemail']; ?></a>
                </span>
            </div>
            <a
                href="http://wpa.qq.com/msgrd?v=3&uin=<?php echo $bd['companyqq']; ?>&site=qq&menu=yes"
                target="_blank"
                class="socialLink s-qq"
                rel="nofollow"
                title="">
                <i class="fa fa-qq"></i>
            </a>
            <a class="socialLink s-weixin" href="javascript:void(0)" title="<?php echo __('ScanQRCode'); ?>">
                <i class="fa fa-wechat"></i>
                <div class="weixin">
                    <div class="img">
                        <img src="<?php echo $bd['companyweixin']; ?>" alt="<?php echo __('ScanQRCode'); ?>" />
                    </div>
                    <p><?php echo __('ScanWithYourMobilePhoneToAddWeChat'); ?></p>
                </div>
            </a>
            <a
                href="mailto:<?php echo $bd['companyemail']; ?>"
                target="_blank"
                class="socialLink s-email"
                rel="nofollow"
                title="<?php echo __('Email'); ?>">
                <i class="fa fa-envelope"></i>
            </a>
        </div>
        <!--友情链接 s-->
        <div class="link">
            <span><?php echo __('Links'); ?></span>
            <ul>
                <?php $__6quaLoyJIi__ = \app\index\model\cms\Link::linkList(1,"10"); if(is_array($__6quaLoyJIi__) || $__6quaLoyJIi__ instanceof \think\Collection || $__6quaLoyJIi__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__6quaLoyJIi__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$link): $mod = ($i % 2 );++$i;?>
                <li>
                    <a href="<?php echo $link['link']; ?>"><?php echo $link['name']; ?></a>
                </li>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
        </div>
        <!--友情链接 e-->
        <div class="fweixin"><img src="<?php echo $bd['companyweixin']; ?>" /></div>
    </div>
    <div class="footer-text anim fadeInRight" data-wow-offset="0">
        <p>
            Copyright © <?php echo date('Y'); ?>
            <a href="<?php echo url('/'); ?>"><?php echo $bd['sitecopyright']; ?></a>
            &nbsp;
            <a href="<?php echo $bd['sitemap']; ?>"><?php echo __('Sitemap'); ?></a>

            <a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?php echo __('ICP'); ?>:<?php echo $bd['siteicp']; ?></a>
        </p>
    </div>
</footer>
<div class="page-bg"></div>
<div id="backTop">
    <?php if($bd['companymobile']): ?>
    <span class="ft-tel">
        <i class="fa fa-phone"></i>
        <small class="telTop"><?php echo $bd['companymobile']; ?></small>
    </span>
    <?php endif; if($bd['companyweixin']): ?>
    <span class="ft-wx">
        <i class="fa fa-wechat"></i>
        <small class="weixin">
            <b class="fa fa-caret-right"></b>
            <img src="<?php echo $bd['companyweixin']; ?>" alt="<?php echo __('ScanQRCode'); ?>" />
        </small>
    </span>
    <?php endif; if($bd['companyqq']): ?>
    <span class="ft-qq">
        <a
            href="http://wpa.qq.com/msgrd?v=3&uin=<?php echo $bd['companyqq']; ?>&site=qq&menu=yes"
            target="_blank"
            class="socialLink s-qq"
            rel="nofollow">
            <i class="fa fa-qq"></i>
        </a>
    </span>
    <?php endif; ?>
    <span id="gttop" onClick="return false;" title="返回顶部">
        <i class="fa fa-arrow-up"></i>
    </span>
</div>

<script src="/template/cms/default/bootstrap/bootstrap.min.js" type="text/javascript"></script>
<script src="/template/cms/default/js/jquery.bxslider.js" type="text/javascript"></script>
<script src="/template/cms/default/js/lib.js"></script>
<script src="/template/cms/default/js/function.js"></script>
<script type="text/javascript">
    (function () {
        var bLazy = new Blazy({
            breakpoints: [{}],
            success: function (element) {
                setTimeout(function () {
                    var parent = element.parentNode;
                    parent.className = parent.className.replace(/bloadingb/, "");
                }, 200);
            },
        });
        var wow = new WOW({
            boxClass: "anim",
            offset: 100,
            mobile: true,
            live: true,
        });
        wow.init();
        // 初始化验证码
        function refreshCaptcha($img) {
           $img.attr("src", "<?php echo url('index/captcha'); ?>?r=" + Math.random());
        }

        // 初始化所有验证码图片
        $("img.codeimg").each(function () {
            refreshCaptcha($(this));
        });

        // 绑定点击刷新事件
        $("img.codeimg").on("click", function () {
            refreshCaptcha($(this));
        });
    })();
</script>

</body>
</html>