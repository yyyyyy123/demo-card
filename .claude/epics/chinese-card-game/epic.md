---
name: chinese-card-game
status: backlog
created: 2025-09-05T17:02:36Z
updated: 2025-09-05T18:17:19Z
progress: 0%
prd: .claude/prds/chinese-card-game.md
github: https://github.com/yyyyyy123/demo-card/issues/1
---

# Epic: 翻翻赏中文卡牌游戏

## 概览

翻翻赏是一个实时多人卡牌游戏平台，核心技术架构基于WebSocket实时通信、状态机驱动的游戏逻辑、分布式锁并发控制和事件驱动的微服务架构。系统支持单人和多人车队两种模式，集成完整的支付系统和奖励机制。

技术栈选择注重简约和可靠性：前端Vue 3 + TypeScript，后端PHP 8.2 + Laravel 10，数据库MySQL + Redis，部署采用Docker容器化。

## 架构决策

### 核心技术选择
- **前端框架**: Vue 3 + TypeScript - 渐进式框架，组合式API提升开发效率
- **状态管理**: Pinia - Vue生态官方推荐，TypeScript友好
- **实时通信**: WebSocket + Socket.io客户端 - 支持Laravel WebSocket广播
- **后端框架**: PHP 8.2 + Laravel 10 - 成熟稳定，丰富的生态系统
- **数据库**: MySQL 5.7 + Redis - 经典组合，运维成熟
- **消息队列**: Redis + Laravel队列 - 内置支持，简化部署

### 设计模式
- **状态机模式**: 游戏状态转换的核心控制逻辑
- **观察者模式**: 实时事件广播到所有参与者
- **策略模式**: 不同游戏模式（单人/车队）的差异化处理
- **命令模式**: 用户操作的统一封装和撤销支持

### 架构原则
- **单一职责**: 每个微服务专注一个业务领域
- **失败快速**: 关键错误立即停止，避免数据不一致
- **幂等性**: 所有操作支持重试，防止重复支付等问题
- **可观测性**: 完整的日志、指标和链路追踪

## 技术方案

### 前端组件架构 (Vue 3)
```
src/
├── components/           # 通用组件
│   ├── common/          # 基础组件
│   │   ├── Timer.vue    # 倒计时组件
│   │   └── Loading.vue  # 加载组件
│   ├── game/            # 游戏相关组件
│   │   ├── GameBoard.vue    # 游戏棋盘组件
│   │   ├── CardFlip.vue     # 翻牌组件
│   │   ├── PlayerList.vue   # 玩家列表组件
│   │   └── GameResult.vue   # 游戏结果组件
│   └── payment/         # 支付相关组件
│       ├── PaymentModal.vue # 支付弹窗
│       └── ContinueModal.vue# 续命弹窗
├── views/               # 页面视图
│   ├── auth/           # 认证相关页面
│   │   └── Login.vue   # 登录页
│   ├── activity/       # 活动相关页面
│   │   ├── ActivityList.vue # 活动列表页
│   │   └── ActivityDetail.vue# 活动详情页
│   ├── game/           # 游戏相关页面
│   │   ├── GameLobby.vue    # 游戏大厅/募集页
│   │   ├── GameRoom.vue     # 游戏房间页
│   │   └── GameResult.vue   # 结算页
│   └── user/           # 用户相关页面
│       └── Profile.vue # 用户资料页
├── stores/             # Pinia状态管理
│   ├── user.ts         # 用户状态
│   ├── game.ts         # 游戏状态
│   ├── activity.ts     # 活动状态
│   └── payment.ts      # 支付状态
├── services/           # API服务层
│   ├── api.ts          # 基础API配置
│   ├── auth.ts         # 认证服务
│   ├── game.ts         # 游戏API
│   ├── payment.ts      # 支付服务
│   └── socket.ts       # WebSocket封装
├── composables/        # Vue 3组合式函数
│   ├── useWebSocket.ts # WebSocket Hook
│   ├── useTimer.ts     # 计时器Hook
│   └── usePayment.ts   # 支付Hook
└── utils/              # 工具函数
    ├── constants.ts    # 常量定义
    └── helpers.ts      # 辅助函数
```

**状态管理策略 (Pinia)**:
- 游戏状态通过WebSocket同步，本地状态仅用于UI优化
- 支付状态独立管理，确保安全性和事务完整性
- 用户会话状态持久化，支持断线重连
- 活动状态缓存，减少重复请求

### 后端服务架构

#### API服务 (Laravel 10)
```
api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/            # API控制器
│   │   │   │   ├── AuthController.php      # 用户认证
│   │   │   │   ├── ActivityController.php  # 活动管理
│   │   │   │   ├── GameController.php      # 游戏逻辑
│   │   │   │   ├── PaymentController.php   # 支付处理
│   │   │   │   └── UserController.php      # 用户管理
│   │   │   └── WebSocket/      # WebSocket控制器
│   │   │       ├── GameRoomController.php  # 游戏房间
│   │   │       └── NotificationController.php # 消息推送
│   │   ├── Middleware/         # 中间件
│   │   │   ├── AuthMiddleware.php
│   │   │   └── GameStateMiddleware.php
│   │   └── Requests/           # 表单验证
│   │       ├── GameActionRequest.php
│   │       └── PaymentRequest.php
│   ├── Models/                 # Eloquent模型
│   │   ├── User.php           # 用户模型
│   │   ├── Activity.php       # 活动模型
│   │   ├── GameSession.php    # 游戏会话
│   │   ├── Player.php         # 玩家模型
│   │   ├── Payment.php        # 支付模型
│   │   └── GameAction.php     # 游戏操作
│   ├── Services/              # 业务服务层
│   │   ├── GameEngine/        # 游戏引擎
│   │   │   ├── GameStateMachine.php # 状态机
│   │   │   ├── CardDeck.php         # 卡牌系统
│   │   │   └── GameLogic.php        # 游戏逻辑
│   │   ├── PaymentService.php      # 支付服务
│   │   ├── WebSocketService.php    # WebSocket服务
│   │   └── NotificationService.php # 通知服务
│   ├── Jobs/                  # 队列任务
│   │   ├── ProcessPayment.php      # 支付处理
│   │   ├── GameTimeout.php         # 游戏超时
│   │   └── SendNotification.php    # 发送通知
│   └── Events/                # 事件定义
│       ├── GameStarted.php         # 游戏开始
│       ├── PlayerJoined.php        # 玩家加入
│       └── PaymentCompleted.php    # 支付完成
├── database/
│   └── migrations/            # 数据库迁移
├── routes/
│   ├── api.php               # API路由
│   └── channels.php          # WebSocket路由
└── config/
    ├── broadcasting.php      # 广播配置
    └── websockets.php        # WebSocket配置
```

#### 管理后台 (Laravel Nova/Filament)
```
admin/
├── app/
│   ├── Nova/                  # Laravel Nova资源
│   │   ├── User.php          # 用户管理
│   │   ├── Activity.php      # 活动管理
│   │   ├── GameSession.php   # 游戏会话管理
│   │   └── Payment.php       # 支付记录管理
│   ├── Policies/             # 权限策略
│   └── Observers/            # 模型观察者
├── resources/
│   └── views/
│       └── admin/            # 管理后台视图
├── routes/
│   └── admin.php            # 管理后台路由
└── database/
    └── seeders/             # 数据填充
        ├── AdminSeeder.php  # 管理员数据
        └── ActivitySeeder.php # 活动数据
```

**数据模型设计 (MySQL 5.7)**:
```sql
-- 用户相关表
CREATE TABLE woo_user (
  id int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  username varchar(32) DEFAULT '' COMMENT '用户名',
  nickname varchar(50) DEFAULT '' COMMENT '昵称',
  mobile varchar(20) DEFAULT '' COMMENT '手机号',
  avatar varchar(255) DEFAULT '' COMMENT '头像',
  money decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '余额',
  status varchar(30) DEFAULT '' COMMENT '状态:0=拉黑,1=正常',
  openid varchar(100) DEFAULT NULL COMMENT 'openid',
  createtime bigint(16) DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (id)
) COMMENT='会员表';

-- 翻翻赏活动表
CREATE TABLE woo_flipping_reward (
  id int(11) NOT NULL AUTO_INCREMENT,
  flipping_reward_name varchar(255) NOT NULL DEFAULT '' COMMENT '翻翻赏名称',
  image varchar(255) NOT NULL DEFAULT '' COMMENT '图片',
  price decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '售价',
  start_time int(11) NOT NULL DEFAULT '0' COMMENT '开始时间',
  end_time int(11) NOT NULL DEFAULT '0' COMMENT '结束时间',
  limit_buy int(11) NOT NULL DEFAULT '0' COMMENT '限购次数',
  pattern enum('one','more') NOT NULL DEFAULT 'one' COMMENT '模式:one=单人,more=车队',
  more_num int(11) NOT NULL DEFAULT '0' COMMENT '车队人数上限',
  recruitment_time int(11) NOT NULL DEFAULT '0' COMMENT '招募时间(秒)',
  card_deck enum('1','2','3','4') NOT NULL DEFAULT '1' COMMENT '牌库配置',
  is_continue tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否开启续命',
  continue_price decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '续命费用',
  continue_limit tinyint(4) NOT NULL DEFAULT '3' COMMENT '续命阈值',
  status tinyint(4) NOT NULL DEFAULT '0' COMMENT '状态:0=关闭,1=开启',
  current_round_number int(11) NOT NULL DEFAULT '0' COMMENT '当前轮次编号',
  PRIMARY KEY (id)
) COMMENT='翻翻赏活动表';

-- 游戏轮次表
CREATE TABLE woo_flipping_reward_round (
  id int(11) NOT NULL AUTO_INCREMENT,
  user_id int(11) NOT NULL DEFAULT '0' COMMENT '车头用户ID',
  round_number int(11) NOT NULL DEFAULT '0' COMMENT '局次编号',
  flipping_reward_id int(11) NOT NULL DEFAULT '0' COMMENT '翻翻赏ID',
  pattern enum('one','more') NOT NULL DEFAULT 'one' COMMENT '模式',
  more_num int(11) NOT NULL DEFAULT '0' COMMENT '车队人数上限',
  real_num int(11) NOT NULL DEFAULT '0' COMMENT '实际人数',
  recruitment_time int(11) NOT NULL DEFAULT '0' COMMENT '募集时间',
  recruit_start_time int(11) NOT NULL DEFAULT '0' COMMENT '募集开始时间',
  recruit_end_time int(11) NOT NULL DEFAULT '0' COMMENT '募集结束时间',
  recruit_status tinyint(4) NOT NULL DEFAULT '3' COMMENT '募集状态',
  status tinyint(4) NOT NULL DEFAULT '0' COMMENT '游戏状态',
  final_status tinyint(4) NOT NULL DEFAULT '0' COMMENT '最终状态',
  use_continue tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否续命',
  life_count int(11) NOT NULL DEFAULT '0' COMMENT '玉米数',
  death_count int(11) NOT NULL DEFAULT '0' COMMENT '火堆数',
  is_win tinyint(4) NOT NULL DEFAULT '-1' COMMENT '胜负结果',
  reward_product_id int(11) NOT NULL DEFAULT '0' COMMENT '奖品ID',
  continue_price decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '续命价格',
  expired_at timestamp NULL DEFAULT NULL COMMENT '翻牌超时时间',
  expired_at_buy_continue timestamp NULL DEFAULT NULL COMMENT '续命超时时间',
  created_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY round_number (round_number)
) COMMENT='翻翻赏轮次表';

-- 车队成员表
CREATE TABLE woo_flipping_reward_team_member (
  id int(11) NOT NULL AUTO_INCREMENT,
  round_number int(11) NOT NULL DEFAULT '0' COMMENT '轮次编号',
  flipping_reward_id int(11) NOT NULL DEFAULT '0' COMMENT '活动ID',
  user_id int(11) NOT NULL DEFAULT '0' COMMENT '用户ID',
  is_leader tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否车头',
  order_id int(11) NOT NULL DEFAULT '0' COMMENT '订单ID',
  join_time int(11) NOT NULL DEFAULT '0' COMMENT '加入时间',
  status tinyint(4) NOT NULL DEFAULT '0' COMMENT '状态',
  is_win tinyint(4) NOT NULL DEFAULT '-1' COMMENT '个人胜负',
  use_continue tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否续命',
  created_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY round_user (round_number,user_id)
) COMMENT='车队成员表';

-- 牌型分布表
CREATE TABLE woo_flipping_reward_round_card_distribution (
  id int(11) NOT NULL AUTO_INCREMENT,
  flipping_reward_id int(11) NOT NULL DEFAULT '0',
  round_number int(11) NOT NULL DEFAULT '0',
  card_serial_number int(11) NOT NULL DEFAULT '1' COMMENT '牌序号',
  card_value tinyint(4) NOT NULL DEFAULT '1' COMMENT '1=玉米,2=火堆',
  created_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id)
) COMMENT='牌型分布表';

-- 操作记录表
CREATE TABLE woo_flipping_reward_round_operation (
  id int(11) NOT NULL AUTO_INCREMENT,
  flipping_reward_id int(11) NOT NULL DEFAULT '0',
  round_number int(11) NOT NULL DEFAULT '0',
  user_id int(11) NOT NULL DEFAULT '0',
  operate_number int(11) NOT NULL DEFAULT '0' COMMENT '操作序号',
  card_serial_number int(11) NOT NULL DEFAULT '1' COMMENT '牌序号',
  card_value tinyint(4) NOT NULL DEFAULT '1' COMMENT '牌值',
  type tinyint(4) NOT NULL DEFAULT '0' COMMENT '操作类型',
  is_continue tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否续命阶段',
  created_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id)
) COMMENT='游戏操作记录表';

-- 消息分发表
CREATE TABLE woo_flipping_reward_team_message (
  id int(11) NOT NULL AUTO_INCREMENT,
  round_number int(11) NOT NULL DEFAULT '0',
  target_user_id int(11) NOT NULL DEFAULT '0',
  type tinyint(4) NOT NULL DEFAULT '1' COMMENT '消息类型',
  operator varchar(255) NOT NULL DEFAULT '' COMMENT '操作描述',
  message_content text COMMENT '消息内容(JSON)',
  is_read tinyint(4) NOT NULL DEFAULT '0',
  created_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id)
) COMMENT='实时消息分发表';

-- 订单表
CREATE TABLE woo_order (
  id int(11) NOT NULL AUTO_INCREMENT,
  user_id int(11) DEFAULT NULL,
  play_type int(11) DEFAULT NULL COMMENT '玩法类型',
  link_id int(11) DEFAULT NULL COMMENT '关联活动ID',
  ordersn varchar(255) DEFAULT NULL COMMENT '订单号',
  total_price decimal(10,2) DEFAULT NULL COMMENT '总价',
  real_price decimal(10,2) DEFAULT NULL COMMENT '实付',
  status varchar(100) DEFAULT NULL COMMENT '支付状态',
  pay_type varchar(100) DEFAULT NULL COMMENT '支付方式',
  flipping_is_continue tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否续命订单',
  flipping_is_leader tinyint(4) NOT NULL DEFAULT '0' COMMENT '是否车头',
  createtime int(11) DEFAULT NULL,
  paytime int(11) DEFAULT NULL,
  PRIMARY KEY (id)
) COMMENT='订单表';

-- 超时调度表
CREATE TABLE woo_flipping_timeout_schedule (
  id int(11) NOT NULL AUTO_INCREMENT,
  round_number int(11) NOT NULL COMMENT '轮次编号',
  timeout_type varchar(20) NOT NULL DEFAULT 'play' COMMENT '超时类型',
  trigger_event varchar(50) NOT NULL COMMENT '触发事件',
  expected_timeout_at datetime NOT NULL COMMENT '预期超时时间',
  sequence_no int(11) NOT NULL DEFAULT '1' COMMENT '序列号',
  status tinyint(1) NOT NULL DEFAULT '1' COMMENT '状态',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) COMMENT='超时调度表';

-- 请求日志表
CREATE TABLE log_request (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  user_id int(11) NOT NULL DEFAULT '0',
  method varchar(100) NOT NULL DEFAULT 'GET',
  url varchar(255) NOT NULL DEFAULT '',
  ip varchar(255) NOT NULL DEFAULT '',
  params text COMMENT '请求参数',
  response_params mediumtext COMMENT '返回参数',
  created_at timestamp NULL DEFAULT NULL,
  updated_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id)
) COMMENT='API请求日志表';
```

### 基础设施架构
- **容器化部署**: Docker + Docker Compose本地开发，Kubernetes生产环境
- **数据库**: MySQL 5.7主库 + Redis缓存，读写分离
- **文件存储**: 阿里云OSS存储游戏资源和明信片
- **监控体系**: Prometheus + Grafana + 日志聚合
- **CDN加速**: 静态资源全球分发

## 实施策略

### 开发阶段规划
**阶段1（周1-4）**: 基础框架搭建
- 搭建前后端基础架构
- 实现用户认证和基础UI
- 完成核心数据模型设计

**阶段2（周5-8）**: 核心游戏功能  
- 实现单人模式完整流程
- 游戏状态机和基础逻辑
- 基础支付集成

**阶段3（周9-12）**: 多人协作系统
- WebSocket实时通信
- 多人车队模式
- 复杂状态同步

**阶段4（周13-16）**: 高级功能
- 断线重连机制  
- 性能优化和压力测试
- 部署和监控完善

### 风险缓解
- **技术风险**: 每阶段原型验证，及早发现架构问题
- **性能风险**: 持续性能监控，预设扩容方案
- **支付风险**: 沙箱环境完整测试，分阶段上线
- **并发风险**: Redis分布式锁 + 数据库事务双重保障

### 测试策略
- **单元测试**: 业务逻辑函数100%覆盖  
- **集成测试**: API接口和数据库操作
- **端到端测试**: 关键用户流程自动化验证
- **压力测试**: 模拟1000并发游戏会话

## Tasks Created
- [ ] 001.md - 基础架构设置 (parallel: false, 3周)
- [ ] 002.md - 用户系统 (parallel: true, 2周)
- [ ] 003.md - 活动管理系统 (parallel: true, 2.5周)
- [ ] 004.md - 游戏引擎开发 (parallel: false, 4周)
- [ ] 005.md - 单人模式实现 (parallel: false, 3周)
- [ ] 006.md - 实时通信系统 (parallel: true, 3周)
- [ ] 007.md - 多人车队模式 (parallel: true, 3周)
- [ ] 008.md - 支付系统集成 (parallel: true, 2.5周)
- [ ] 009.md - 断线重连机制 (parallel: true, 2周)
- [ ] 010.md - 部署与监控 (parallel: false, 2周)

Total tasks: 10
Parallel tasks: 6
Sequential tasks: 4
Estimated total effort: 27周 (约6.75个月)

## 依赖关系

### 外部服务依赖
- **支付服务**: 微信支付/支付宝API - 关键路径，需要备用方案
- **云基础设施**: 阿里云ECS、RDS、Redis - 选择多可用区部署  
- **CDN服务**: 静态资源加速 - 影响用户体验，优先级高
- **短信服务**: 登录验证码 - 可以用其他验证方式替代

### 内部团队依赖
- **UI/UX设计**: 游戏界面设计 - 影响开发进度，需提前并行
- **运营策略**: 游戏参数和奖励配置 - 影响产品定位
- **安全审计**: 支付安全和游戏公平性 - 上线前必须完成
- **测试团队**: 端到端测试和压力测试 - 质量保障关键环节


## 成功标准（技术层面）

### 性能基准
- **响应时间**: API平均响应 < 100ms，WebSocket消息延迟 < 50ms
- **吞吐能力**: 支持1000并发游戏会话，10,000并发WebSocket连接
- **资源使用**: 单会话内存占用 < 10MB，CPU使用率峰值 < 80%

### 质量门禁
- **代码质量**: TypeScript严格模式，ESLint零警告，测试覆盖率 > 90%
- **安全标准**: 支付PCI DSS合规，数据传输HTTPS，敏感信息加密存储
- **可用性指标**: 系统可用性 > 99.9%，故障恢复时间 < 3分钟

### 验收标准
- **功能完整性**: 所有PRD需求100%实现，边界情况处理完善
- **用户体验**: 界面响应流畅，操作反馈及时，错误处理友好  
- **运维友好**: 日志结构化，监控指标完整，故障排查便捷

## 预估工作量

### 总体时间线
**开发周期**: 16周（4个月）
**团队规模**: 8人（2前端 + 3后端 + 1测试 + 1运维 + 1产品）
**总工作量**: 约128人周

### 关键路径项目
1. **游戏引擎开发**（4周）- 阻塞所有游戏功能
2. **实时通信架构**（3周）- 影响多人功能开发
3. **支付系统集成**（3周）- 商业化核心，需要严格测试
4. **性能优化调试**（2周）- 上线前关键工作

### 风险缓冲
预留20%的时间缓冲应对：
- 第三方服务集成复杂度超预期
- 性能调优和并发问题解决
- 用户体验优化和细节完善
- 安全审计发现的问题修复

技术架构强调简约原则，避免过度设计，优先保证核心功能稳定可靠，为后续迭代预留扩展空间。