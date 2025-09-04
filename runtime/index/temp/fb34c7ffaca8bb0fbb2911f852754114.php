<?php /*a:6:{s:62:"D:\system\phpEnv\www\heyue.com\template\cms\default\index.html";i:1751504910;s:61:"D:\system\phpEnv\www\heyue.com\template\cms\default\base.html";i:1751504910;s:66:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\head.html";i:1751504910;s:65:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\nav.html";i:1751504910;s:70:"D:\system\phpEnv\www\heyue.com\template\cms\default\user\userinfo.html";i:1751504910;s:66:"D:\system\phpEnv\www\heyue.com\template\cms\default\comm\foot.html";i:1751504910;}*/ ?>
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
  <meta name="keywords" content="<?php echo htmlentities((string) $bd['sitekeywords']); ?>" />
  <meta name="description" content="<?php echo htmlentities((string) $bd['sitedescription']); ?> " />
  <title><?php echo htmlentities((string) $bd['sitetitle']); ?></title>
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
                    <a href="<?php echo url('/'); ?>" title="<?php echo htmlentities((string) $bd['sitetitle']); ?>">
                        <img class="logoa" src="<?php echo htmlentities((string) $bd['sitelogo']); ?>" alt="<?php echo htmlentities((string) $bd['sitetitle']); ?>">
                        <img class="logob" src="<?php echo htmlentities((string) $bd['logo2']); ?>" alt="<?php echo htmlentities((string) $bd['sitetitle']); ?>"><?php echo htmlentities((string) $bd['sitetitle']); ?></a>
                </h1>
            </div>

            <div class="navbar-light d-flex align-items-center">
                <ul class="navbar">
                    <li <?php if($sort['tcode']===0): ?>class="active" <?php endif; ?>><a href="<?php echo url('/'); ?>"><?php echo __('Home'); ?></a>
                    </li>
                    <?php $__d0ouAUEvMi__ = \app\index\model\cms\ContentSort::navList(0,"",""); if(is_array($__d0ouAUEvMi__) || $__d0ouAUEvMi__ instanceof \think\Collection || $__d0ouAUEvMi__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__d0ouAUEvMi__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
                    <li class="<?php if($sort['tcode']==$nav['scode']): ?> active <?php endif; ?>">
                        <a href="<?php echo htmlentities((string) $nav['link']); ?>"><?php echo htmlentities((string) $nav['name']); ?></a>
                        <ul>
                            <?php $__1XrcWOuZTo__ = \app\index\model\cms\ContentSort::navList($nav['scode'],"",""); if(is_array($__1XrcWOuZTo__) || $__1XrcWOuZTo__ instanceof \think\Collection || $__1XrcWOuZTo__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__1XrcWOuZTo__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$nav): $mod = ($i % 2 );++$i;$nav["i"]=$i;?>
                            <li><a href="<?php echo htmlentities((string) $nav['link']); ?>"><?php echo htmlentities((string) $nav['name']); ?></a></li>
                            <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__1XrcWOuZTo__; ?>
                        </ul>
                    </li>
                    <?php endforeach; endif; else: echo "" ;endif; $__LASTLIST__=$__d0ouAUEvMi__; ?>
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
        src="<?php echo htmlentities((string) htmlentities((string) full_url($user['avatar']))); ?>"
        style="width: 20px; height: 20px; border-radius: 50%"
        alt=""
      />
    </span>
    <span class="pull-left ml-2">
      <?php echo htmlentities((string) htmlentities((string) $user['nickname'])); ?>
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
                action="<?php echo htmlentities((string) $bd['scaction']); ?>">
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

<div class="container Wauto">
  <div class="sliderbox">
    <div class="slider">
      <div id="slideBox" class="slideBox">
        <ul id="slider">
          <?php $__zD8rOXyCgn__ = \app\index\model\cms\Slide::slideList(1,"5"); if(is_array($__zD8rOXyCgn__) || $__zD8rOXyCgn__ instanceof \think\Collection || $__zD8rOXyCgn__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__zD8rOXyCgn__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$slide): $mod = ($i % 2 );++$i;?>
          <li class="slide">
            <img src="<?php echo htmlentities((string) $slide['pic']); ?>" alt="<?php echo htmlentities((string) $slide['title']); ?>" />
            <div class="container slide-content text-center">
              <div class="style-banner">
                <h5><?php echo htmlentities((string) $slide['title']); ?></h5>
                <h4 class="mb-lg-3 mb-2"><?php echo htmlentities((string) $slide['subtitle']); ?></h4>
              </div>
              <div class="view-buttn mt-md-4 mt-sm-4 mt-3">
                <a href="<?php echo htmlentities((string) $slide['link']); ?>" class="btn scroll">立即查看</a>
              </div>
            </div>
          </li>
          <?php endforeach; endif; else: echo "" ;endif; ?>
        </ul>
      </div>
    </div>
  </div>

  <div class="main w1200">
    <div class="article w1">
      <!--产品中心 s-->
      <div class="PostBox back2">
        <article class="post">
          <?php $__TZsSvEIKHg__ = \app\index\model\cms\ContentSort::getMultSort("5");if(is_array($__TZsSvEIKHg__) || $__TZsSvEIKHg__ instanceof \think\Collection || $__TZsSvEIKHg__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__TZsSvEIKHg__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sort): $mod = ($i % 2 );++$i;?>
          <div class="postTitle anim fadeInUp">
            <h3>
              <i class="fa fa-quote-left"></i>
              <?php echo htmlentities((string) $sort['name']); ?>
            </h3>
            <span class="title2"><?php echo htmlentities((string) $sort['subname']); ?></span>
          </div>
          <?php endforeach; endif; else: echo "" ;endif; unset($sort);$sort=$listsort; ?>
          <div class="PostShow">
            <ul>
              <?php $__VfSuJz5Zbs__ = \app\index\model\cms\Content::contentList(['num'=>8,'page'=>false,'start'=>0,'fuzzy'=>1,"scode"=>5]);$__VfSuJz5Zbs__data__ = $__VfSuJz5Zbs__["data"];$page = $__VfSuJz5Zbs__["page"]; if(is_array($__VfSuJz5Zbs__data__) || $__VfSuJz5Zbs__data__ instanceof \think\Collection || $__VfSuJz5Zbs__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__VfSuJz5Zbs__data__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;$list["i"]=$i;?>
              <li class="anim fadeInUp">
                <div class="post-img loading">
                  <a
                    class="pic float-left"
                    href="<?php echo htmlentities((string) $list['link']); ?>"
                    title="<?php echo htmlentities((string) $list['title']); ?>"
                    rel="bookmark"
                  >
                    <div class="msk"></div>
                    <i class="fa fa-search"></i>
                    <img
                      class="b-lazy"
                      src="<?php echo htmlentities((string) $list['ico']); ?>"
                      data-src="<?php echo htmlentities((string) $list['ico']); ?>"
                      alt="<?php echo htmlentities((string) $list['title']); ?>"
                    />
                  </a>
                </div>
                <a href="<?php echo htmlentities((string) $list['link']); ?>" title="<?php echo htmlentities((string) $list['title']); ?>">
                  <h4><?php echo htmlentities((string) $list['title']); ?></h4>
                  <i class="h2"><?php echo htmlentities((string) $list['description']); ?></i>
                  <div class="pt-2">
                    <i class="fa fa-long-arrow-right"></i>
                  </div>
                </a>
              </li>
              <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
          </div>
        </article>
      </div>
      <!--产品中心 e-->

      <!--关于我们 s-->
      <div class="PostBox about">
        <article class="post">
          <div class="postAbout anim fadeInRight">
            <?php $__YOiraNgSum__ = \app\index\model\cms\ContentSort::getMultSort("1");if(is_array($__YOiraNgSum__) || $__YOiraNgSum__ instanceof \think\Collection || $__YOiraNgSum__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__YOiraNgSum__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sort): $mod = ($i % 2 );++$i;?>
            <div class="postTitle">
              <h3>
                <i class="fa fa-quote-left"></i>
                <?php echo htmlentities((string) $sort['name']); ?>
              </h3>
              <span class="title2"><?php echo htmlentities((string) $sort['subname']); ?></span>
            </div>
            <?php endforeach; endif; else: echo "" ;endif; unset($sort);$sort=$listsort; $content = \app\index\model\cms\Content::getContent("1"); if($content): ?>
            <div class="PostText"><?php echo htmlentities((string) $content['description']); ?></div>
            <div class="more anim fadeInUp">
              <a href="<?php echo htmlentities((string) $content['link']); ?>">
                <span><?php echo __('View Details'); ?> +</span>
              </a>
            </div>
            <?php else: ?><?php echo "" ;?><?php endif; ?>
          </div>
          <?php $__NyQA2iH8Jw__ = \app\index\model\cms\Slide::slideList(2,"5"); if(is_array($__NyQA2iH8Jw__) || $__NyQA2iH8Jw__ instanceof \think\Collection || $__NyQA2iH8Jw__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__NyQA2iH8Jw__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$slide): $mod = ($i % 2 );++$i;?>
          <div
            class="aboutImg anim fadeInLeft"
            style="background-image: url(<?php echo htmlentities((string) $slide['pic']); ?>)"
          ></div>
          <?php endforeach; endif; else: echo "" ;endif; ?>
        </article>
      </div>
      <!--关于我们 e-->

      <!--案例展示 s-->
      <div class="PostBox back1">
        <article class="post">
          <?php $__eJr4oC6ilO__ = \app\index\model\cms\ContentSort::getMultSort("8");if(is_array($__eJr4oC6ilO__) || $__eJr4oC6ilO__ instanceof \think\Collection || $__eJr4oC6ilO__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__eJr4oC6ilO__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sort): $mod = ($i % 2 );++$i;?>
          <div class="postTitle anim fadeInUp">
            <h3>
              <i class="fa fa-quote-left"></i>
              <?php echo htmlentities((string) $sort['name']); ?>
            </h3>
            <span class="title2"><?php echo htmlentities((string) $sort['subname']); ?></span>
          </div>

          <div class="PostShow">
            <ul>
              <?php $__JFRdOgrMnv__ = \app\index\model\cms\Content::contentList(['num'=>15,'page'=>false,'start'=>0,'fuzzy'=>1,"scode"=>8]);$__JFRdOgrMnv__data__ = $__JFRdOgrMnv__["data"];$page = $__JFRdOgrMnv__["page"]; if(is_array($__JFRdOgrMnv__data__) || $__JFRdOgrMnv__data__ instanceof \think\Collection || $__JFRdOgrMnv__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__JFRdOgrMnv__data__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;$list["i"]=$i;?>
              <li class="anim fadeInUp case-item">
                <div class="post-img loading">
                  <a
                    class="pic float-left"
                    href="<?php echo htmlentities((string) $list['link']); ?>"
                    title="<?php echo htmlentities((string) $list['title']); ?>"
                    rel="bookmark"
                  >
                    <div class="msk"></div>
                    <i class="fa fa-search"></i>
                    <img
                      class="b-lazy"
                      src="<?php echo htmlentities((string) $list['ico']); ?>"
                      data-src="<?php echo htmlentities((string) $list['ico']); ?>"
                      alt="<?php echo htmlentities((string) $list['title']); ?>"
                    />
                  </a>
                </div>
                <h4>
                  <a href="<?php echo htmlentities((string) $list['link']); ?>" title="<?php echo htmlentities((string) $list['title']); ?>"><?php echo htmlentities((string) $list['title']); ?></a>
                </h4>
              </li>
              <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
          </div>
          <div class="more anim fadeInUp">
            <a href="<?php echo htmlentities((string) $sort['link']); ?>">
              <span><?php echo __('View More'); ?> +</span>
            </a>
          </div>
          <?php endforeach; endif; else: echo "" ;endif; unset($sort);$sort=$listsort; ?>
        </article>
      </div>
      <!--案例展示 e-->

      <!--服务团队 s-->
      <div
        class="PostBox back3"
        style="background-image: url('template/default/images/cbg.jpg')"
      >
        <article class="post team">
          <?php $__9JZ5SDvFUT__ = \app\index\model\cms\ContentSort::getMultSort("9");if(is_array($__9JZ5SDvFUT__) || $__9JZ5SDvFUT__ instanceof \think\Collection || $__9JZ5SDvFUT__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__9JZ5SDvFUT__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sort): $mod = ($i % 2 );++$i;?>
          <div class="postTitle anim fadeInUp">
            <h3>
              <i class="fa fa-quote-left"></i>
              <?php echo htmlentities((string) $sort['name']); ?>
            </h3>
            <span class="title2"><?php echo htmlentities((string) $sort['subname']); ?></span>
          </div>
          <?php endforeach; endif; else: echo "" ;endif; unset($sort);$sort=$listsort; ?>
          <div class="PicBox">
            <div class="ImgBox">
              <ul class="slider2">
                <?php $__DsiwU2h7e6__ = \app\index\model\cms\Content::contentList(['num'=>15,'page'=>false,'start'=>0,'fuzzy'=>1,"scode"=>9]);$__DsiwU2h7e6__data__ = $__DsiwU2h7e6__["data"];$page = $__DsiwU2h7e6__["page"]; if(is_array($__DsiwU2h7e6__data__) || $__DsiwU2h7e6__data__ instanceof \think\Collection || $__DsiwU2h7e6__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__DsiwU2h7e6__data__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;$list["i"]=$i;?>
                <li class="anim fadeInUp">
                  <div class="LiBox">
                    <a href="<?php echo htmlentities((string) $list['link']); ?>" title="<?php echo htmlentities((string) $list['title']); ?>" rel="bookmark">
                      <div class="post-img loading">
                        <img src="<?php echo htmlentities((string) $list['ico']); ?>" alt="<?php echo htmlentities((string) $list['title']); ?>" />
                      </div>
                      <div class="post-text">
                        <span><?php echo htmlentities((string) $list['title']); ?></span>
                        <p><?php echo htmlentities((string) $list['description']); ?></p>
                      </div>
                    </a>
                  </div>
                </li>
                <?php endforeach; endif; else: echo "" ;endif; ?>
              </ul>
            </div>
          </div>
        </article>
      </div>
      <!--服务团队 e-->

      <!--新闻中心 s-->
      <div class="PostBox back2">
        <article class="post news n1">
          <?php $__7FiDmq54dA__ = \app\index\model\cms\ContentSort::getMultSort("2");if(is_array($__7FiDmq54dA__) || $__7FiDmq54dA__ instanceof \think\Collection || $__7FiDmq54dA__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__7FiDmq54dA__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$sort): $mod = ($i % 2 );++$i;?>
          <div class="postTitle anim fadeInUp">
            <h3>
              <i class="fa fa-quote-left"></i>
              <?php echo htmlentities((string) $sort['name']); ?>
            </h3>
            <span class="title2"><?php echo htmlentities((string) $sort['subname']); ?></span>
          </div>

          <div class="PostNews">
            <ul>
              <?php $__LlRCtNEAX7__ = \app\index\model\cms\Content::contentList(['num'=>15,'page'=>false,'start'=>0,'fuzzy'=>1,"scode"=>2]);$__LlRCtNEAX7__data__ = $__LlRCtNEAX7__["data"];$page = $__LlRCtNEAX7__["page"]; if(is_array($__LlRCtNEAX7__data__) || $__LlRCtNEAX7__data__ instanceof \think\Collection || $__LlRCtNEAX7__data__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__LlRCtNEAX7__data__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$list): $mod = ($i % 2 );++$i;$list["i"]=$i;?>
              <li class="anim fadeInUp">
                <div class="post-img loading">
                  <a
                    class="pic"
                    href="<?php echo htmlentities((string) $list['link']); ?>"
                    title="<?php echo htmlentities((string) $list['title']); ?>"
                    rel="bookmark"
                  >
                    <div class="msk"></div>
                    <i class="fa fa-search"></i>
                    <img
                      class="b-lazy"
                      src="<?php echo htmlentities((string) $list['ico']); ?>"
                      data-src="<?php echo htmlentities((string) $list['ico']); ?>"
                      alt="<?php echo htmlentities((string) $list['title']); ?>"
                    />
                  </a>
                </div>
                <h4>
                  <a href="<?php echo htmlentities((string) $list['link']); ?>" title="<?php echo htmlentities((string) $list['title']); ?>"><?php echo htmlentities((string) $list['title']); ?></a>
                </h4>
                <span class="time">
                  <i class="fa fa-clock-o"></i>
                  <?php echo htmlentities((string) $list['date']); ?>
                </span>
                <span>
                  <i class="fa fa-eye fa-fw"></i>
                  <?php echo htmlentities((string) $list['visits']); ?>
                </span>
                <p><?php echo htmlentities((string) substr_both($list['description'],0,55)); ?></p>
              </li>
              <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
          </div>
          <div class="more anim fadeInUp">
            <a href="<?php echo htmlentities((string) $sort['link']); ?>">
              <span><?php echo __('View More'); ?> +</span>
            </a>
          </div>
          <?php endforeach; endif; else: echo "" ;endif; unset($sort);$sort=$listsort; ?>
        </article>
      </div>
      <!--新闻中心 e-->
    </div>
  </div>
</div>

<footer class="footer">
    <div class="sidebar">
        <div class="widget widget-tie social anim fadeInLeft">
            <div class="addBox">
                <span class="tel">
                    <i class="fa fa-phone-square"></i>
                    <a href="tel:<?php echo htmlentities((string) $bd['companyphone']); ?>"><?php echo htmlentities((string) $bd['companyphone']); ?></a>
                </span>
                <span class="add"><?php echo __('Address'); ?>：<?php echo htmlentities((string) $bd['companyaddress']); ?></span>
                <span>
                    <?php echo __('Phone'); ?>：
                    <a href="tel:<?php echo htmlentities((string) $bd['companymobile']); ?>"><?php echo htmlentities((string) $bd['companymobile']); ?></a>
                </span>
                <span>
                    <?php echo __('Email'); ?>：
                    <a href="tel:<?php echo htmlentities((string) $bd['companyemail']); ?>"><?php echo htmlentities((string) $bd['companyemail']); ?></a>
                </span>
            </div>
            <a
                href="http://wpa.qq.com/msgrd?v=3&uin=<?php echo htmlentities((string) $bd['companyqq']); ?>&site=qq&menu=yes"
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
                        <img src="<?php echo htmlentities((string) $bd['companyweixin']); ?>" alt="<?php echo __('ScanQRCode'); ?>" />
                    </div>
                    <p><?php echo __('ScanWithYourMobilePhoneToAddWeChat'); ?></p>
                </div>
            </a>
            <a
                href="mailto:<?php echo htmlentities((string) $bd['companyemail']); ?>"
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
                <?php $__n27zf1sSOE__ = \app\index\model\cms\Link::linkList(1,"10"); if(is_array($__n27zf1sSOE__) || $__n27zf1sSOE__ instanceof \think\Collection || $__n27zf1sSOE__ instanceof \think\Paginator): $i = 0; $__LIST__ = $__n27zf1sSOE__;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$link): $mod = ($i % 2 );++$i;?>
                <li>
                    <a href="<?php echo htmlentities((string) $link['link']); ?>"><?php echo htmlentities((string) $link['name']); ?></a>
                </li>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </ul>
        </div>
        <!--友情链接 e-->
        <div class="fweixin"><img src="<?php echo htmlentities((string) $bd['companyweixin']); ?>" /></div>
    </div>
    <div class="footer-text anim fadeInRight" data-wow-offset="0">
        <p>
            Copyright © <?php echo date('Y'); ?>
            <a href="<?php echo url('/'); ?>"><?php echo htmlentities((string) $bd['sitecopyright']); ?></a>
            &nbsp;
            <a href="<?php echo htmlentities((string) $bd['sitemap']); ?>"><?php echo __('Sitemap'); ?></a>

            <a href="https://beian.miit.gov.cn" target="_blank" rel="nofollow"><?php echo __('ICP'); ?>:<?php echo htmlentities((string) $bd['siteicp']); ?></a>
        </p>
    </div>
</footer>
<div class="page-bg"></div>
<div id="backTop">
    <?php if($bd['companymobile']): ?>
    <span class="ft-tel">
        <i class="fa fa-phone"></i>
        <small class="telTop"><?php echo htmlentities((string) $bd['companymobile']); ?></small>
    </span>
    <?php endif; if($bd['companyweixin']): ?>
    <span class="ft-wx">
        <i class="fa fa-wechat"></i>
        <small class="weixin">
            <b class="fa fa-caret-right"></b>
            <img src="<?php echo htmlentities((string) $bd['companyweixin']); ?>" alt="<?php echo __('ScanQRCode'); ?>" />
        </small>
    </span>
    <?php endif; if($bd['companyqq']): ?>
    <span class="ft-qq">
        <a
            href="http://wpa.qq.com/msgrd?v=3&uin=<?php echo htmlentities((string) $bd['companyqq']); ?>&site=qq&menu=yes"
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