<?php /*a:6:{s:68:"D:\system\phpEnv\www\heyue.com\template\cms\default\productlist.html";i:1751504910;s:61:"D:\system\phpEnv\www\heyue.com\template\cms\default\base.html";i:1751504910;s:66:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\head.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\nav.html";i:1751504910;s:70:"D:\system\phpEnv\www\heyue.com\template\cms\default\user\userinfo.html";i:1751504910;s:66:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\foot.html";i:1751504910;}*/ ?>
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
                    <?php $__hfuaj7ReCW__ = \app\index\model\cms\ContentSort::navList(0,"",""); if(is_array($__hfuaj7ReCW__) || $__hfuaj7ReCW__ instanceof \think\Collection || $__hfuaj7ReCW__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__hfuaj7ReCW__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
                    <li class="<?php if($sort['tcode']==$nav['scode']): ?> active <?php endif; ?>">
                        <a href="<?php echo $nav['link']; ?>"><?php echo $nav['name']; ?></a>
                        <ul>
                            <?php $__3Eo5BajC7v__ = \app\index\model\cms\ContentSort::navList($nav['scode'],"",""); if(is_array($__3Eo5BajC7v__) || $__3Eo5BajC7v__ instanceof \think\Collection || $__3Eo5BajC7v__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__3Eo5BajC7v__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
                            <li><a href="<?php echo $nav['link']; ?>"><?php echo $nav['name']; ?></a></li>
                            <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__3Eo5BajC7v__; ?>
                        </ul>
                    </li>
                    <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__hfuaj7ReCW__; ?>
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

<style>
  .tabs-group {
    position: relative;
    overflow-y: hidden;
  }
  .tabs-group .title {
    float: left;
    padding: 10px 0;
    width: 80px;
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    word-wrap: normal;
  }
  .tabs-group .content {
    list-style: none;
    padding: 0;
    margin: 0 0 0 60px;
  }
  .tabs-group .content > li {
    float: left;
    padding: 5px 12px;
  }
  .tabs-group .content > li > a {
    display: block;
    padding: 5px 10px;
    border: none;
    -webkit-border-radius: 4px;
    -webkit-background-clip: padding-box;
    -moz-border-radius: 4px;
    -moz-background-clip: padding;
    border-radius: 4px;
    background-clip: padding-box;
    color: #333;
    -webkit-transition: all 0.3s ease;
    -moz-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s ease;
  }
  .tabs-group .content > li.active > a,
  .tabs-group .content > li:focus > a,
  .tabs-group .content > li:hover > a {
    color: #fff;
  }
</style>
<div class="container Wauto">
  <div class="bnBox cateBn">
    <div class="cateBnImg" style="background-image: url(<?php echo $sort['pic']; ?>)"></div>
  </div>
  <div class="main w1200">
    <div class="article w1">
      <div class="archive-top anim fadeInUp">
        <div class="archive-title">
          <h1><?php echo $sort['name']; ?></h1>
          <span></span>
        </div>
        <div class="archive-description">
          <p><?php echo $sort['description']; ?></p>
        </div>
      </div>
      <div class="subcate anim fadeInUp" data-wow-delay=".3s">
        <div id="subcate" data-type="sort" data-infoid="2">
          <ul>
            <?php $__0lTGcE8ouX__ = \app\index\model\cms\ContentSort::navList($sort['tcode'],"",""); if(is_array($__0lTGcE8ouX__) || $__0lTGcE8ouX__ instanceof \think\Collection || $__0lTGcE8ouX__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__0lTGcE8ouX__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
            <li class="<?php if($nav['scode']==$sort['scode']): ?>active<?php endif; ?>">
              <a href="<?php echo $nav['link']; ?>"><?php echo $nav['name']; ?></a>
            </li>
            <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__0lTGcE8ouX__; ?>
          </ul>
        </div>

        <div class="tabs-group">
          <div class="title"><?php echo __('Type'); ?>:</div>
          <ul class="content clearfix">
            <li><?php echo \app\index\model\cms\Extfield::getSelectAllLabel(['field'=>'ext_type','text'=>'','class'=>'','active'=>'']); ?></li>
            <?php $__rTKYa5EyjC__ = \app\index\model\cms\Extfield::getSelect("ext_type"); if(is_array($__rTKYa5EyjC__) || $__rTKYa5EyjC__ instanceof \think\Collection || $__rTKYa5EyjC__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__rTKYa5EyjC__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$select): $mod = ($i % 2 );++$i;?>
            <li class="<?php echo !empty($select['current']) ? 'active' : ''; ?>">
              <a href="<?php echo $select['link']; ?>"><?php echo $select['value']; ?></a>
            </li>
            <?php endforeach; endif; else: echo "" ;endif; ?>
          </ul>
          <div class="title"><?php echo __('Color'); ?>:</div>
          <ul class="content clearfix">
            <li><?php echo \app\index\model\cms\Extfield::getSelectAllLabel(['field'=>'ext_color','text'=>'','class'=>'','active'=>'']); ?></li>
            <?php $__5PF2SIeaEJ__ = \app\index\model\cms\Extfield::getSelect("ext_color"); if(is_array($__5PF2SIeaEJ__) || $__5PF2SIeaEJ__ instanceof \think\Collection || $__5PF2SIeaEJ__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__5PF2SIeaEJ__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$select): $mod = ($i % 2 );++$i;?>
            <li class="<?php echo !empty($select['current']) ? 'active' : ''; ?>">
              <a href="<?php echo $select['link']; ?>"><?php echo $select['value']; ?></a>
            </li>
            <?php endforeach; endif; else: echo "" ;endif; ?>
          </ul>
        </div>
      </div>

      <div class="post list">
        <div class="PostShow">
          <ul>
            <?php $__uAhY6D2c45__ = \app\index\model\cms\Content::contentList(['num'=>15,'page'=>false,'start'=>0,'fuzzy'=>1,"scode"=>$sort["scode"],"page"=>1]);$__uAhY6D2c45__data__ = $__uAhY6D2c45__["data"];$page = $__uAhY6D2c45__["page"]; if(is_array($__uAhY6D2c45__data__) || $__uAhY6D2c45__data__ instanceof \think\Collection || $__uAhY6D2c45__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__uAhY6D2c45__data__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;$list["i"]=$i;?>
            <li data-id="<?php echo $list['scode']; ?>" class="anim fadeInUp">
              <div class="post-img loading">
                <a
                  class="pic float-left"
                  href="<?php echo $list['link']; ?>"
                  title="<?php echo $list['title']; ?>"
                  rel="bookmark"
                >
                  <div class="msk"></div>
                  <i class="fa fa-search"></i>
                  <img
                    class="b-lazy"
                    src="<?php echo $list['ico']; ?>"
                    data-src="<?php echo $list['ico']; ?>"
                    alt="<?php echo $list['title']; ?>"
                  />
                </a>
              </div>
              <a href="<?php echo $list['link']; ?>" title="<?php echo $list['title']; ?>">
                <h4><?php echo $list['title']; ?></h4>
                <i class="h2"><?php echo $list['description']; ?></i>
                <div class="pt-2">
                  <i class="fa fa-long-arrow-right"></i>
                </div>
              </a>
            </li>
            <?php endforeach; endif; else: echo "" ;endif; ?>
          </ul>
        </div>
        <div class="clearfix"></div>
      </div>
    </div>
    <nav class="text-center"><?php echo $page['bar']; ?></nav>
  </div>
</div>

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
                <?php $__eDgah3U0RN__ = \app\index\model\cms\Link::linkList(1,"10"); if(is_array($__eDgah3U0RN__) || $__eDgah3U0RN__ instanceof \think\Collection || $__eDgah3U0RN__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__eDgah3U0RN__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$link): $mod = ($i % 2 );++$i;?>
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