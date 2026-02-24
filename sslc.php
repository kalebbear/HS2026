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
$pageTitle = '实施流程';
$breadcrumbItems = [
    ['title' => '首页', 'url' => 'index.php'],
    ['title' => '华赛工具', 'url' => 'hstools.php'],
    ['title' => '实施流程', 'url' => null]
];
include 'pageheader.php';
?>
        <div class="m-ctypes">
          
          <!-- 实施流程介绍 -->
          <section class="m-section">
            <div class="container">
              <div class="row">
                <div class="col-12">
                  <h2 class="m-teaserboxwide__title" style="text-align: center; margin-bottom: 40px;">
                    <span class="red">实施流程</span>
                  </h2>
                  
                  <div style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 40px;">
                    <p style="font-size: 16px; line-height: 1.8; color: #333;">
                      为确保华赛研发管理工具能够与企业现行的研发管理流程完美融合，确保公司业务的连续性，华赛研发管理工具在企业分为<strong>七个阶段</strong>实施：
                    </p>
                  </div>

                  <!-- 七个阶段 -->
                  <div style="display: flex; flex-direction: column; gap: 30px;">
                    
                    <!-- 第一阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">1</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">建立实施策略</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          主要从商务和技术上来计划项目的范围，并确定项目的目标。这一阶段的工作，包括建立由公司主要领导为首的项目实施领导小组和各部门有关人员参加的项目实施小组，并开始对员工进行初步的业务管理观念和方法培训。具体制定出企业实施应用管理的策略和目标。
                        </p>
                      </div>
                    </div>

                    <!-- 第二阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">2</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">业务流程分析</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          主要是定义项目的内容，即对现行的管理进行仔细地回顾和描述，从而认识项目的业务和技术上的具体要求。一般在这个分阶段要编写一个项目定义分析报告，可以更多地是借助于流程图的形式来描述目前的流程，并从中找出希望改进的地方，为进一步解决方案的设计创造条件。为此，需对项目实施小组的成员进行比较系统的业务管理的概念和华赛软件系统功能层次的培训。
                        </p>
                      </div>
                    </div>

                    <!-- 第三阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">3</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">设计解决方案</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          主要是对上阶段形成的业务分析流程，结合业务管理的基本概念和具体的软件功能，逐项进行回顾、分析，以便对目前每个管理业务流程，提出解决方案。解决方案也许是直接可以套用系统中某些功能，也许是对现行管理流程作一些改进，也可能是对软件系统作一些必要的二次开发。这时一般应编写项目说明书之类的文档，作为一个里程碑也作为建立系统的设计任务书。
                        </p>
                      </div>
                    </div>

                    <!-- 第四阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">4</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">建立应用系统</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          本阶段需根据前一阶段拟订的方案，对管理上（或组织上）需改进之处制定改进方案，包括调整分工、规范流程、统一方法、标准信息编码等。从软件来讲，系统初始化设计及二次开发工作可开始进行。这样建立起一个符合企业管理思想的应用系统。此时大量的基础数据的整理工作也将着手进行。
                        </p>
                      </div>
                    </div>

                    <!-- 第五阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">5</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">文档编码</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          在建立应用系统的同时，除了必须对软件进行二次开发，按软件工程要求提供必须的文档以外，对管理要改进的流程及方法等方面，也必须编写或修改原来的制度、职责、流程图。这时，系统一旦已建立起来，可着手对最终用户的主要应用进行培训。
                        </p>
                      </div>
                    </div>

                    <!-- 第六阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">6</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">系统切换</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          在这个阶段，为了减少系统实施时的风险，各职能部门分别按照自己的日常业务活动，参照已文档化的流程，运行计算机系统进行测试，以证实其系统是基本可行的。这时才开始正式向新系统输入数据、创建初态、定义参数、开始运行。为了保证切换的成功，这时项目领导小组要求及时地发布许多指令，来逐步地进行系统地切换。一般来讲，能有一个新老系统并行的运行期间，风险可更小些。
                        </p>
                      </div>
                    </div>

                    <!-- 第七阶段 -->
                    <div style="display: flex; gap: 25px; align-items: flex-start;">
                      <div style="flex-shrink: 0; width: 70px; height: 70px; background: #4a6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 28px; font-weight: bold;">7</div>
                      <div style="flex: 1; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #4a6fa5; font-size: 20px;">运行维护</h4>
                        <p style="margin: 0; color: #666; line-height: 1.8;">
                          在并行一段时间后，事实证明系统是安全、可靠、可行的，那么可以正式投入运行。并在运行中作好有关的记录和报告，并及时地发现运行中的问题，以便进行维护、升级和定制化开发。
                        </p>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- CTA Section -->
          <section class="m-section" style="background-color: #f8f9fa;">
            <div class="container">
              <div class="row">
                <div class="col-12" style="text-align: center;">
                  <h2 class="m-teaserboxwide__title" style="margin-bottom: 20px;">
                    <span class="red">了解PLMStar平台</span>
                  </h2>
                  <p style="color: #666; margin-bottom: 30px; font-size: 16px;">查看PLMStar研发企业管理平台的详细介绍</p>
                  <a href="hstools.php" class="btn btn-primary" style="background-color: #4a6fa5; border-color: #4a6fa5; padding: 12px 30px; font-size: 16px;">工具介绍</a>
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
