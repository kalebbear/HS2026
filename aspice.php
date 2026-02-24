<!DOCTYPE html>
<html lang="zh-CN">
<?php include 'head.php'; ?>
  <link rel="stylesheet" href="synspace.com/en/main.css" />
  <body
    class="wp-singular page-template-default page wp-embed-responsive wp-theme-synspace"
  >
    <div id="app">
<?php include 'header.php'; ?>
      <main id="main" class="main">
<?php
$pageTitle = 'ASPICE';
$breadcrumbItems = [
    ['title' => '首页', 'url' => 'index.php'],
    ['title' => 'ASPICE', 'url' => null]
];
include 'pageheader.php';
?>
        <div class="m-ctypes">
          <section class="m-textimage" data-imgpos="left">
            <div class="container">
              <div class="row">
                <div class="m-textimage__image">
                  <picture class="no-lazyload">
                    <img
                      src="synspace.com/img/s1.webp"
                      alt=""
                      title="ASPICE" />
                  </picture>
                </div>
                <div class="m-textimage__content">
                  <h2 class="m-textimage__title">
                    <span class="red">什么是ASPICE?</span>
                  </h2>
                  <div class="m-textimage__text">
                    <p>
                      ASPICE全称是"Automotive Software Process Improvement and Capacity dEtermination"，汽车软件过程改进及能力评定，是汽车行业用于评价软件开发团队的研发能力水平的模型框架。最初由欧洲20多家主要汽车制造商共同制定，于2005年发布，目的是为了指导汽车零部件研发厂商的软件开发流程，从而改善车载软件的质量。
                    </p>
                    <p>
                      多年以来，ASPICE在欧洲汽车行业内被广泛用于研发流程改善及供应商的研发能力评价。
                    </p>
                    <p style="margin-top: 20px;">
                      <a href="whataspice.php" style="color: #4a6fa5; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                        查看更多
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                      </a>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </section>
          
         
          
          <section class="m-teaserbox">
            <div class="container">
              <div class="row">
                <div class="m-teaserbox__inner">
                  <h2 class="m-teaserbox__title">
                    <span class="red">实施ASPICE的好处</span>
                  </h2>
                  <ul class="m-teaserbox__items">
                    <li class="m-teaserbox__item">
                      <div class="m-teaserbox__icon" data-icon="rocket"></div>
                      <div class="m-teaserbox__content">
                        <h4 class="m-teaserbox__headline">提升软件质量</h4>
                        <div class="m-teaserbox__text">
                          通过标准化的开发流程，减少软件缺陷，提高车载软件的质量和可靠性。
                        </div>
                      </div>
                    </li>
                    <li class="m-teaserbox__item">
                      <div class="m-teaserbox__icon" data-icon="shield-check"></div>
                      <div class="m-teaserbox__content">
                        <h4 class="m-teaserbox__headline">满足主机厂要求</h4>
                        <div class="m-teaserbox__text">
                          获得ASPICE认证，满足国际主流汽车制造商的供应商准入要求。
                        </div>
                      </div>
                    </li>
                    <li class="m-teaserbox__item">
                      <div class="m-teaserbox__icon" data-icon="users"></div>
                      <div class="m-teaserbox__content">
                        <h4 class="m-teaserbox__headline">提升团队能力</h4>
                        <div class="m-teaserbox__text">
                          规范团队开发流程，提升软件开发团队的整体能力和专业水平。
                        </div>
                      </div>
                    </li>
                    <li class="m-teaserbox__item">
                      <div class="m-teaserbox__icon" data-icon="clock"></div>
                      <div class="m-teaserbox__content">
                        <h4 class="m-teaserbox__headline">缩短开发周期</h4>
                        <div class="m-teaserbox__text">
                          优化开发流程，减少返工和浪费，提高开发效率，缩短产品上市时间。
                        </div>
                      </div>
                    </li>
                    <li class="m-teaserbox__item">
                      <div class="m-teaserbox__icon" data-icon="coins"></div>
                      <div class="m-teaserbox__content">
                        <h4 class="m-teaserbox__headline">降低开发成本</h4>
                        <div class="m-teaserbox__text">
                          通过流程改进，减少缺陷和返工，降低整体开发成本。
                        </div>
                      </div>
                    </li>
                    <li class="m-teaserbox__item">
                      <div class="m-teaserbox__icon" data-icon="trophy"></div>
                      <div class="m-teaserbox__content">
                        <h4 class="m-teaserbox__headline">提升市场竞争力</h4>
                        <div class="m-teaserbox__text">
                          获得国际认可的ASPICE认证，提升企业形象，增强在汽车行业的市场竞争力。
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </section>
          <section class="m-section">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <h2 class="m-teaserboxwide__title" style="text-align: center; margin-bottom: 40px;">
                    <span class="red">ASPICE实施步骤</span>
                  </h2>
                  
                  <div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 20px; margin-bottom: 30px;">
                    <div style="display: flex; align-items: center; flex: 1; min-width: 200px;">
                      <div style="width: 80px; height: 80px; background-color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #333; font-size: 24px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        1
                      </div>
                      <div style="margin-left: 20px; flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600;">差距分析</h4>
                        <p style="margin: 0; font-size: 14px; color: #666;">识别当前差距<br />制定改进计划</p>
                      </div>
                    </div>
                    <div style="color: #333; font-size: 24px;">→</div>
                    <div style="display: flex; align-items: center; flex: 1; min-width: 200px;">
                      <div style="width: 80px; height: 80px; background-color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #333; font-size: 24px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        2
                      </div>
                      <div style="margin-left: 20px; flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600;">流程定义</h4>
                        <p style="margin: 0; font-size: 14px; color: #666;">定义开发流程<br />建立质量标准</p>
                      </div>
                    </div>
                    <div style="color: #333; font-size: 24px;">→</div>
                    <div style="display: flex; align-items: center; flex: 1; min-width: 200px;">
                      <div style="width: 80px; height: 80px; background-color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #333; font-size: 24px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        3
                      </div>
                      <div style="margin-left: 20px; flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600;">培训宣导</h4>
                        <p style="margin: 0; font-size: 14px; color: #666;">ASPICE培训<br />流程宣导</p>
                      </div>
                    </div>
                  </div>
                  <div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 20px;">
                    <div style="display: flex; align-items: center; flex: 1; min-width: 200px;">
                      <div style="width: 80px; height: 80px; background-color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #333; font-size: 24px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        4
                      </div>
                      <div style="margin-left: 20px; flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600;">试点实施</h4>
                        <p style="margin: 0; font-size: 14px; color: #666;">选择试点项目<br />流程试运行</p>
                      </div>
                    </div>
                    <div style="color: #333; font-size: 24px;">→</div>
                    <div style="display: flex; align-items: center; flex: 1; min-width: 200px;">
                      <div style="width: 80px; height: 80px; background-color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #333; font-size: 24px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        5
                      </div>
                      <div style="margin-left: 20px; flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600;">全面推广</h4>
                        <p style="margin: 0; font-size: 14px; color: #666;">流程优化<br />全面推广应用</p>
                      </div>
                    </div>
                    <div style="color: #333; font-size: 24px;">→</div>
                    <div style="display: flex; align-items: center; flex: 1; min-width: 200px;">
                      <div style="width: 80px; height: 80px; background-color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #333; font-size: 24px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        6
                      </div>
                      <div style="margin-left: 20px; flex-grow: 1;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 600;">评估认证</h4>
                        <p style="margin: 0; font-size: 14px; color: #666;">内部评估<br />正式认证</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          
          <section class="m-textimage" data-imgpos="left">
            <div class="container">
              <div class="row">
                <div class="m-textimage__image">
                  <picture class="no-lazyload">
                    <img
                      src="synspace.com/app/uploads/2025/06/illustration_contact_aspice.jpg"
                      alt=""
                      title="ASPICE认证" />
                  </picture>
                </div>
                <div class="m-textimage__content" style="display: flex;
    justify-content: center;">
                  <div style="display: flex; flex-direction: column; height: 100%; justify-content: center;">
                    <a href="whataspicerz.php" style="color: #4a6fa5; text-decoration: none; font-size: 18px; margin-bottom: 40px; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                      <svg style="width: 20px; height: 20px; margin-right: 10px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 16v-4M12 8h.01"></path>
                      </svg>
                      了解ASPICE认证
                    </a>
                    <a href="carryaspicerz.php" style="color: #4a6fa5; text-decoration: none; font-size: 18px; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                      <svg style="width: 20px; height: 20px; margin-right: 10px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                      </svg>
                      ASPICE认证流程
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </section>
          
          <section class="m-teaserboxwide">
            <div class="container">
              <div class="row">
                <div class="m-teaserboxwide__inner">
                  <h2 class="m-teaserboxwide__title">
                    <span class="red">行业解决方案</span>
                  </h2>
                  <ul class="m-teaserboxwide__items">
                    <li class="m-teaserboxwide__item">
                      <a
                        href="#"
                        class="m-teaserboxwide__link"
                        target="">
                        <div class="m-teaserboxwide__content">
                          <div
                            class="m-teaserboxwide__icon"
                            data-icon="car"></div>
                          <h4 class="m-teaserboxwide__headline">
                            整车制造商
                          </h4>
                          <h5 class="m-teaserboxwide__subline">
                            解决方案
                          </h5>
                          <div class="m-teaserboxwide__text">
                            提升车载软件质量，建立供应商评价体系
                          </div>
                        </div>
                      </a>
                    </li>
                    <li class="m-teaserboxwide__item">
                      <a
                        href="#"
                        class="m-teaserboxwide__link"
                        target="">
                        <div class="m-teaserboxwide__content">
                          <div
                            class="m-teaserboxwide__icon"
                            data-icon="cog"></div>
                          <h4 class="m-teaserboxwide__headline">
                            汽车零部件供应商
                          </h4>
                          <h5 class="m-teaserboxwide__subline">
                            解决方案
                          </h5>
                          <div class="m-teaserboxwide__text">
                            满足主机厂要求，提升软件开发能力
                          </div>
                        </div>
                      </a>
                    </li>
                    <li class="m-teaserboxwide__item">
                      <a
                        href="#"
                        class="m-teaserboxwide__link"
                        target="">
                        <div class="m-teaserboxwide__content">
                          <div
                            class="m-teaserboxwide__icon"
                            data-icon="chip"></div>
                          <h4 class="m-teaserboxwide__headline">
                            汽车电子厂商
                          </h4>
                          <h5 class="m-teaserboxwide__subline">
                            解决方案
                          </h5>
                          <div class="m-teaserboxwide__text">
                            提升电子系统软件质量，符合汽车行业标准
                          </div>
                        </div>
                      </a>
                    </li>
                    <li class="m-teaserboxwide__item">
                      <a
                        href="#"
                        class="m-teaserboxwide__link"
                        target="">
                        <div class="m-teaserboxwide__content">
                          <div
                            class="m-teaserboxwide__icon"
                            data-icon="brain"></div>
                          <h4 class="m-teaserboxwide__headline">
                            智能驾驶厂商
                          </h4>
                          <h5 class="m-teaserboxwide__subline">
                            解决方案
                          </h5>
                          <div class="m-teaserboxwide__text">
                            确保自动驾驶软件安全，满足功能安全要求
                          </div>
                        </div>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </section>
          
          <!-- 相关链接 -->
          <section class="m-section" style="background-color: #f8f9fa;">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <h2 class="m-teaserboxwide__title" style="text-align: center; margin-bottom: 40px;">
                    <span class="red">相关链接</span>
                  </h2>
                  <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px;">
                    <!-- VDA-QMC -->
                    <div style="flex: 1; min-width: 280px; max-width: 350px; text-align: center;">
                      <a href="https://vdaqmc.de/en/" target="_blank" style="text-decoration: none; display: block;">
                        <img src="synspace.com/img/lj1.png" alt="VDA-QMC" style="max-width: 200px; height: auto; margin-bottom: 15px;">
                        <h4 style="color: #4a6fa5; margin: 0 0 10px 0; font-size: 16px;">VDA-QMC</h4>
                        <p style="color: #666; font-size: 13px; margin: 0 0 5px 0;">ASPICE版权方，考试管理、书籍发行</p>
                        <p style="color: #999; font-size: 12px; margin: 0;">https://vdaqmc.de/en/</p>
                      </a>
                    </div>
                    <!-- iNtacs -->
                    <div style="flex: 1; min-width: 280px; max-width: 350px; text-align: center;">
                      <a href="https://intacs.info" target="_blank" style="text-decoration: none; display: block;">
                        <img src="synspace.com/img/lj2.png" alt="iNtacs" style="max-width: 200px; height: auto; margin-bottom: 15px;">
                        <h4 style="color: #4a6fa5; margin: 0 0 10px 0; font-size: 16px;">iNtacs</h4>
                        <p style="color: #666; font-size: 13px; margin: 0 0 5px 0;">ASPICE官方、资质管理、活动发布、社区发展</p>
                        <p style="color: #999; font-size: 12px; margin: 0;">https://intacs.info</p>
                      </a>
                    </div>
                    <!-- AutomotiveSpice -->
                    <div style="flex: 1; min-width: 280px; max-width: 350px; text-align: center;">
                      <a href="https://www.automotivespice.com" target="_blank" style="text-decoration: none; display: block;">
                        <img src="synspace.com/img/lj3.png" alt="AutomotiveSpice" style="max-width: 200px; height: auto; margin-bottom: 15px;">
                        <h4 style="color: #4a6fa5; margin: 0 0 10px 0; font-size: 16px;">AutomotiveSpice</h4>
                        <p style="color: #666; font-size: 13px; margin: 0 0 5px 0;">ASPICE标准发布网站</p>
                        <p style="color: #999; font-size: 12px; margin: 0;">https://www.automotivespice.com</p>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          
        </div>
      </main>
<?php include 'footer.php'; ?>
    </div>
<?php include 'scripts.php'; ?>
  </body>
</html>
