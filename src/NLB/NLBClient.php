<?php
/**
 * Copyright 2026 UCloud Technology Co., Ltd.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace UCloud\NLB;

use UCloud\Core\Client;
use UCloud\Core\Exception\UCloudException;
use UCloud\NLB\Apis\AddNLBTargetsRequest;
use UCloud\NLB\Apis\AddNLBTargetsResponse;
use UCloud\NLB\Apis\CreateNLBListenerRequest;
use UCloud\NLB\Apis\CreateNLBListenerResponse;
use UCloud\NLB\Apis\CreateNetworkLoadBalancerRequest;
use UCloud\NLB\Apis\CreateNetworkLoadBalancerResponse;
use UCloud\NLB\Apis\DeleteNLBListenerRequest;
use UCloud\NLB\Apis\DeleteNLBListenerResponse;
use UCloud\NLB\Apis\DeleteNetworkLoadBalancerRequest;
use UCloud\NLB\Apis\DeleteNetworkLoadBalancerResponse;
use UCloud\NLB\Apis\DescribeNLBListenersRequest;
use UCloud\NLB\Apis\DescribeNLBListenersResponse;
use UCloud\NLB\Apis\DescribeNetworkLoadBalancersRequest;
use UCloud\NLB\Apis\DescribeNetworkLoadBalancersResponse;
use UCloud\NLB\Apis\GetNetworkLoadBalancerPriceRequest;
use UCloud\NLB\Apis\GetNetworkLoadBalancerPriceResponse;
use UCloud\NLB\Apis\RemoveNLBTargetsRequest;
use UCloud\NLB\Apis\RemoveNLBTargetsResponse;
use UCloud\NLB\Apis\UpdateNLBListenerAttributeRequest;
use UCloud\NLB\Apis\UpdateNLBListenerAttributeResponse;
use UCloud\NLB\Apis\UpdateNLBTargetsAttributeRequest;
use UCloud\NLB\Apis\UpdateNLBTargetsAttributeResponse;
use UCloud\NLB\Apis\UpdateNetworkLoadBalancerAttributeRequest;
use UCloud\NLB\Apis\UpdateNetworkLoadBalancerAttributeResponse;

/**
 * This client is used to call actions of **NLB** service
 */
class NLBClient extends Client
{

    /**
     * AddNLBTargets - 给监听器添加后端服务节点
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/add_nlb_targets
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID。
     *     "ListenerId" => (string) 监听器的ID。
     *     "Targets" => (array<object>) [
     *         [
     *             "ResourceType" => (string) 服务节点的类型。限定枚举值："UHost" / "UNI"/"UPM"/"IP"，默认值："UHost"；非IP类型，如果该资源有多个IP，将只能添加主IP；非IP类型，展示时，会显示相关资源信息，IP类型只展示IP信息。
     *             "ResourceId" => (string) 服务节点的资源ID。在非IP类型时，必传
     *             "ResourceName" => (string) 服务节点的资源名称
     *             "VPCId" => (string) 服务节点的VPC资源ID。在IP类型时，必传
     *             "SubnetId" => (string) 服务节点的子网资源ID。
     *             "ResourceIP" => (string) 服务节点的IP。在IP类型时，必传
     *             "Port" => (integer) 服务节点的端口，限定取值：[1-65535]
     *             "Weight" => (integer) 服务节点的权重。限定取值：[1-100]，默认值1；仅在加权轮询、加权最小连接数算法时有效
     *             "Enabled" => (boolean) 服务节点是否启用
     *             "Region" => (string) 服务节点所在地域
     *         ]
     *     ]
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "Targets" => (array<object>) [
     *         [
     *             "Region" => (string) 服务节点所在地域
     *             "ResourceType" => (string) 服务节点的类型
     *             "ResourceId" => (string) 服务节点的资源ID。在非IP类型时，必传
     *             "ResourceName" => (string) 服务节点的资源名称
     *             "VPCId" => (string) 服务节点的VPC资源ID。在IP类型时，必传
     *             "SubnetId" => (string) 服务节点的子网资源ID。在IP类型时，必传
     *             "ResourceIP" => (string) 服务节点的IP。在IP类型时，必传
     *             "Port" => (integer) 服务节点的端口
     *             "Weight" => (integer) 服务节点的权重。支持更新
     *             "Enabled" => (boolean) 服务节点是否开启
     *             "Id" => (string) 服务节点的标识 ID说明：添加服务节点的时候无需传更新服务节点属性时必传
     *             "State" => (string) 服务节点的健康检查状态说明：描述服务节点信息时显示限定枚举值："Healthy"/"Unhealthy"
     *         ]
     *     ]
     * ]
     *
     * @return AddNLBTargetsResponse
     * @throws UCloudException
     */
    public function addNLBTargets(AddNLBTargetsRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new AddNLBTargetsResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * CreateNLBListener - 创建监听器
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/create_nlb_listener
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "Protocol" => (string) 监听协议限定取值："TCP"/"UDP"
     *     "HealthCheckConfig" => (object) [
     *         "Port" => (integer) 健康检查探测端口 说明： 限定取值：[1-65535]，Ping 探测下，端口可填 0
     *         "Enabled" => (boolean) 是否开启健康检查功能。暂时不支持关闭，默认 true
     *         "Type" => (string) 健康检查方式 限定取值："Port"/"UDP"/"Ping" 默认值：“Port”，Ping 只允许 UDP 协议监听器设置
     *         "ReqMsg" => (string) UDP" 检查模式的请求字符串
     *         "ResMsg" => (string) "UDP" 检查模式的预期响应字符串
     *     ]
     *     "Name" => (string) 监听器的名称限定字符长度：[1-255]限定特殊字符，仅支持：-_.默认值：listener
     *     "Remark" => (string) 监听器的备注信息限定字符长度：[0-255]
     *     "StartPort" => (integer) 端口范围的起始端口限定取值：[1-65535]默认值 1
     *     "EndPort" => (integer) 端口范围的结束端口限定取值：[1-65535]取值不小于起始端口默认值 65535
     *     "Scheduler" => (string) 负载均衡算法限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin"默认值 "RoundRobin"
     *     "StickinessTimeout" => (integer) 会话保持超时时间。单位：秒限定取值：[60-900]，0 表示不开启会话保持默认值60
     *     "ForwardSrcIPMethod" => (string) 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "ListenerId" => (string) 监听器的ID
     * ]
     *
     * @return CreateNLBListenerResponse
     * @throws UCloudException
     */
    public function createNLBListener(CreateNLBListenerRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new CreateNLBListenerResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * CreateNetworkLoadBalancer - 创建网络型负载均衡
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/create_network_load_balancer
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "VPCId" => (string) 载均衡实例所属的VPC资源ID
     *     "SubnetId" => (string) 负载均衡实例所属的子网资源ID
     *     "ApiVersion" => (string) API 版本，限定取值 "v1.0"/"v2.0"，默认值："v2.0"
     *     "Tag" => (string) 负载均衡实例所属的业务组ID
     *     "Name" => (string) 负载均衡实例的名称限定字符长度：[1-255]限定特殊字符，仅支持：-_.默认值：nlb
     *     "Remark" => (string) 负载均衡实例的备注信息限定字符长度：[0-255]
     *     "IPVersion" => (string) 负载均衡实例的IP协议，限定取值："IPv4"/"IPv6"/"DualStack"，默认值："IPv4"
     *     "ChargeType" => (string) 付费模式，限定取值："Dynamic"/"Month"/"Year"
     *     "Quantity" => (integer) 购买的时长，ChargeType = "Month"，Quantity = 0 代表购买到月底，其余情况必须赋值
     *     "SecurityMode" => (string) 安全规则类型，支持不绑定，限定取值 " "/"SecGroup"
     *     "SecGroups" => (array<object>) [
     *         [
     *             "SecGroupId" => (string) 安全规则选择 SecGroup 后，改值必须填入，为安全组ID
     *             "Name" => (string) 安全规则选择 SecGroup 后，改值必须填入，为安全组名称
     *             "Priority" => (integer) 安全规则选择 SecGroup 后，改值必须填入，为安全组优先级，限定取值 [1, 5]，数值越小优先级越高
     *         ]
     *     ]
     *     "CouponId" => (string) 代金券code
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "NLBId" => (string) 返回的NLBId
     * ]
     *
     * @return CreateNetworkLoadBalancerResponse
     * @throws UCloudException
     */
    public function createNetworkLoadBalancer(CreateNetworkLoadBalancerRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new CreateNetworkLoadBalancerResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DeleteNLBListener - 删除一个网络型负载均衡监听器
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/delete_nlb_listener
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "ListenerId" => (string) 监听器的ID
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return DeleteNLBListenerResponse
     * @throws UCloudException
     */
    public function deleteNLBListener(DeleteNLBListenerRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DeleteNLBListenerResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DeleteNetworkLoadBalancer - 删除负载均衡实例
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/delete_network_load_balancer
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "ReleaseEIP" => (boolean) 删除NLB时释放绑定的EIP
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return DeleteNetworkLoadBalancerResponse
     * @throws UCloudException
     */
    public function deleteNetworkLoadBalancer(DeleteNetworkLoadBalancerRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DeleteNetworkLoadBalancerResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DescribeNLBListeners - 描述监听器
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/describe_nlb_listeners
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID。未指定 ListenerId ，则描述指定的 LoadBalancerId 下的所有监听器
     *     "ListenerId" => (string) 监听器的ID
     *     "Limit" => (integer) 限制返回的监听器数量
     *     "Offset" => (integer) 设置监听器的偏移量
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "TotalCount" => (integer) 全部个数
     *     "Listeners" => (array<object>) 返回的监听器列表[
     *         [
     *             "ListenerId" => (string) 监听器的ID
     *             "Name" => (string) 监听器的名称
     *             "Remark" => (string) 监听器的备注信息
     *             "StartPort" => (integer) 端口范围的起始端口
     *             "EndPort" => (integer) 端口范围的结束端口
     *             "Protocol" => (string) 监听协议，限定取值："TCP"/"UDP"
     *             "Scheduler" => (string) 负载均衡算法，限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin "
     *             "StickinessTimeout" => (integer) 会话保持超时时间。单位：秒，0表示不开启会话保持
     *             "ForwardSrcIPMethod" => (string) 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     *             "HealthCheckConfig" => (object) 健康检查相关配置 [
     *                 "Enabled" => (boolean) 是否开启健康检查功能。
     *                 "Port" => (integer) 健康检查探测端口说明：限定取值：[1-65535]
     *                 "Type" => (string) 健康检查方式限定取值："Port"/"UDP"/"Ping" /"HTTP"默认值：“Port”
     *                 "Interval" => (integer) 健康检查间隔时间限定取值：[1-60] 单位秒默认 2s
     *                 "MinSuccess" => (integer) 健康检查最小成功数限定取值：[1-10] 默认 3
     *                 "MaxFail" => (integer) 健康检查最大失败数限定取值：[1-10] 默认 3
     *                 "ReqMsg" => (string) UDP" 检查模式的请求字符串"HTTP" 检查模式的请求 json 字符串
     *                 "ResMsg" => (string) "UDP" 检查模式的预期响应字符串"HTTP" 检查模式的响应状态码
     *             ]
     *             "Targets" => (array<object>) 服务节点信息[
     *                 [
     *                     "Region" => (string) 服务节点所在地域
     *                     "ResourceType" => (string) 服务节点的类型
     *                     "ResourceId" => (string) 服务节点的资源ID。在非IP类型时，必传
     *                     "ResourceName" => (string) 服务节点的资源名称
     *                     "VPCId" => (string) 服务节点的VPC资源ID。在IP类型时，必传
     *                     "SubnetId" => (string) 服务节点的子网资源ID。在IP类型时，必传
     *                     "ResourceIP" => (string) 服务节点的IP。在IP类型时，必传
     *                     "Port" => (integer) 服务节点的端口
     *                     "Weight" => (integer) 服务节点的权重。支持更新
     *                     "Enabled" => (boolean) 服务节点是否开启
     *                     "Id" => (string) 服务节点的标识 ID说明：添加服务节点的时候无需传更新服务节点属性时必传
     *                     "State" => (string) 服务节点的健康检查状态说明：描述服务节点信息时显示限定枚举值："Healthy"/"Unhealthy"
     *                 ]
     *             ]
     *             "State" => (string) listener 健康状态，"Healthy"/"Unhealthy"/"PartialHealth"/"None"
     *             "DeletionProtection" => (boolean) 是否开启删除保护
     *         ]
     *     ]
     * ]
     *
     * @return DescribeNLBListenersResponse
     * @throws UCloudException
     */
    public function describeNLBListeners(DescribeNLBListenersRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DescribeNLBListenersResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DescribeNetworkLoadBalancers - 描述负载均衡实例
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/describe_network_load_balancers
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "ShowDetail" => (boolean) 是否获取监听器和后端服务节点的详细信息
     *     "NLBIds" => (array<string>) 负载均衡实例的ID，数组
     *     "VPCId" => (string) 限定所在的VPC
     *     "SubnetId" => (string) 限定所在的子网
     *     "Offset" => (integer) 数据偏移量，默认为0
     *     "Limit" => (integer) 数据分页值，默认为100
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "TotalCount" => (integer) 满足条件的负载均衡实例总数
     *     "NLBs" => (array<object>) 返回的负载均衡实例列表[
     *         [
     *             "NLBId" => (string) 负载均衡实例的ID
     *             "Name" => (string) 负载均衡实例的名称
     *             "Tag" => (string) 负载均衡实例所属的业务组ID
     *             "Remark" => (string) 负载均衡实例的备注信息
     *             "IPVersion" => (string) 负载均衡实例支持的IP协议版本
     *             "VPCId" => (string) 负载均衡实例所属的VPC资源ID
     *             "SubnetId" => (string) 负载均衡实例所属的子网资源ID
     *             "IPInfos" => (array<object>) 绑定的IP信息 [
     *                 [
     *                     "Id" => (string) 唯一标识 ID
     *                     "IP" => (string) IP 地址
     *                     "Type" => (integer) IP 类型，1（前向 IP）/ 2（后向 IP）
     *                     "IPVersion" => (string) IP协议版本，限定枚举值："IPv4" / "IPv6"
     *                     "AddressType" => (string) 网络模式，限定枚举值："Internet" / "Intranet"
     *                     "OperatorName" => (string) 外网IP的运营商信息，限定枚举值："Telecom" / "Unicom"/"International"/"Bgp"/"Duplet"/"BGPPro"/"China-mobile"/"Anycast"
     *                     "BandwidthType" => (integer) 带宽类型，限定枚举值：0（普通带宽）/ 1（共享带宽）
     *                     "Bandwidth" => (integer) 带宽值。单位 M
     *                 ]
     *             ]
     *             "ForwardingMode" => (string) 负载均衡实例的转发模式
     *             "ChargeType" => (string) 付费模式
     *             "PurchaseValue" => (integer) 有效期（计费）
     *             "CreateTime" => (integer) 负载均衡实例创建时间。格式为 Unix Timestamp
     *             "Listeners" => (array<object>) [
     *                 [
     *                     "ListenerId" => (string) 监听器的ID
     *                     "Name" => (string) 监听器的名称
     *                     "Remark" => (string) 监听器的备注信息
     *                     "StartPort" => (integer) 端口范围的起始端口
     *                     "EndPort" => (integer) 端口范围的结束端口
     *                     "Protocol" => (string) 监听协议，限定取值："TCP"/"UDP"
     *                     "Scheduler" => (string) 负载均衡算法，限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin "
     *                     "StickinessTimeout" => (integer) 会话保持超时时间。单位：秒，0表示不开启会话保持
     *                     "ForwardSrcIPMethod" => (string) 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     *                     "HealthCheckConfig" => (object) 健康检查相关配置 [
     *                         "Enabled" => (boolean) 是否开启健康检查功能。
     *                         "Port" => (integer) 健康检查探测端口说明：限定取值：[1-65535]
     *                         "Type" => (string) 健康检查方式限定取值："Port"/"UDP"/"Ping" /"HTTP"默认值：“Port”
     *                         "Interval" => (integer) 健康检查间隔时间限定取值：[1-60] 单位秒默认 2s
     *                         "MinSuccess" => (integer) 健康检查最小成功数限定取值：[1-10] 默认 3
     *                         "MaxFail" => (integer) 健康检查最大失败数限定取值：[1-10] 默认 3
     *                         "ReqMsg" => (string) UDP" 检查模式的请求字符串"HTTP" 检查模式的请求 json 字符串
     *                         "ResMsg" => (string) "UDP" 检查模式的预期响应字符串"HTTP" 检查模式的响应状态码
     *                     ]
     *                     "Targets" => (array<object>) 服务节点信息[
     *                         [
     *                             "Region" => (string) 服务节点所在地域
     *                             "ResourceType" => (string) 服务节点的类型
     *                             "ResourceId" => (string) 服务节点的资源ID。在非IP类型时，必传
     *                             "ResourceName" => (string) 服务节点的资源名称
     *                             "VPCId" => (string) 服务节点的VPC资源ID。在IP类型时，必传
     *                             "SubnetId" => (string) 服务节点的子网资源ID。在IP类型时，必传
     *                             "ResourceIP" => (string) 服务节点的IP。在IP类型时，必传
     *                             "Port" => (integer) 服务节点的端口
     *                             "Weight" => (integer) 服务节点的权重。支持更新
     *                             "Enabled" => (boolean) 服务节点是否开启
     *                             "Id" => (string) 服务节点的标识 ID说明：添加服务节点的时候无需传更新服务节点属性时必传
     *                             "State" => (string) 服务节点的健康检查状态说明：描述服务节点信息时显示限定枚举值："Healthy"/"Unhealthy"
     *                         ]
     *                     ]
     *                     "State" => (string) listener 健康状态，"Healthy"/"Unhealthy"/"PartialHealth"/"None"
     *                     "DeletionProtection" => (boolean) 是否开启删除保护
     *                 ]
     *             ]
     *             "Status" => (string) NLB 状态：Normal-正常；Closed-欠费停服；Deleted 已删除
     *             "AutoRenewEnabled" => (boolean) 是否开启自动续费
     *         ]
     *     ]
     * ]
     *
     * @return DescribeNetworkLoadBalancersResponse
     * @throws UCloudException
     */
    public function describeNetworkLoadBalancers(DescribeNetworkLoadBalancersRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DescribeNetworkLoadBalancersResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * GetNetworkLoadBalancerPrice - 获取负载均衡价格
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/get_network_load_balancer_price
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "ChargeType" => (string) 付费模式限定枚举值："Year" / "Month"/ "Dynamic"默认获取三种价格
     *     "PayMode" => (string) 负载均衡实例计费方式限定枚举值："Instance" / "LCU"默认值："Instance"
     *     "Quantity" => (integer) 购买时长按小时购买（Dynamic）时无需此参数。月付时，此参数传 0，代表了购买至月末默认 1
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "Prices" => (array<object>) [
     *         [
     *             "ChargeType" => (string) 负载均衡付费方式
     *             "Price" => (number) 购买负载均衡的实际价格，单位“元”
     *             "CustomPrice" => (number) 用户折后价，单位“元”。CustomPrice=OriginalPrice*用户折扣
     *             "OriginalPrice" => (number) 购买负载均衡的原价，单位“元”
     *             "PurchaseValue" => (integer) 资源有效期，以Unix Timestamp表示
     *         ]
     *     ]
     * ]
     *
     * @return GetNetworkLoadBalancerPriceResponse
     * @throws UCloudException
     */
    public function getNetworkLoadBalancerPrice(GetNetworkLoadBalancerPriceRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new GetNetworkLoadBalancerPriceResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * RemoveNLBTargets - 删除后端服务节点
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/remove_nlb_targets
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "ListenerId" => (string) 监听器的ID
     *     "Ids" => (array<string>) 服务节点的标识ID。单次请求不能超过 40 个
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return RemoveNLBTargetsResponse
     * @throws UCloudException
     */
    public function removeNLBTargets(RemoveNLBTargetsRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new RemoveNLBTargetsResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * UpdateNLBListenerAttribute - 更新监听器属性
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/update_nlb_listener_attribute
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "ListenerId" => (string) 负载均衡实例的ID
     *     "Name" => (string) 监听器的名称
     *     "Remark" => (string) 监听器的备注信息
     *     "StartPort" => (integer) 端口范围的起始端口 限定取值：[1-65535] 默认值 1，只有全端口模式支持修改
     *     "EndPort" => (integer) 端口范围的结束端口 限定取值：[1-65535] 取值不小于起始端口 默认值 65535，只有全端口模式支持修改
     *     "Scheduler" => (string) 负载均衡算法 限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin" 默认值 "RoundRobin"
     *     "StickinessTimeout" => (integer) 会话保持超时时间。单位：秒说明：限定取值：[60-900]，0 表示不开启会话保持默认值60
     *     "ForwardSrcIPMethod" => (string) 传递源 IP 方法。限定取值："" / "None" / "Toa"，空字符串和 None 代表关闭。
     *     "HealthCheckConfig" => (object) [
     *         "Enabled" => (boolean) 是否开启健康检查功能。暂时不支持关闭，默认 true
     *         "Port" => (integer) 健康检查探测端口 说明： 限定取值：[1-65535]
     *         "Type" => (string) 健康检查方式 限定取值："Port"/"UDP"/"Ping" 默认值：“Port”
     *         "ReqMsg" => (string) UDP" 检查模式的请求字符串
     *         "ResMsg" => (string) "UDP" 检查模式的预期响应字符串
     *     ]
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return UpdateNLBListenerAttributeResponse
     * @throws UCloudException
     */
    public function updateNLBListenerAttribute(UpdateNLBListenerAttributeRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new UpdateNLBListenerAttributeResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * UpdateNLBTargetsAttribute - 更新后端服务节点属性
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/update_nlb_targets_attribute
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "ListenerId" => (string) 监听器的ID
     *     "Targets" => (array<object>) [
     *         [
     *             "Id" => (string) 服务节点的ID
     *             "Enabled" => (boolean) 是否禁用服务节点
     *             "Weight" => (integer) 服务节点的权重。限定取值：[1-100]，默认值1；仅在加权轮询、加权最小连接数算法时有效
     *         ]
     *     ]
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return UpdateNLBTargetsAttributeResponse
     * @throws UCloudException
     */
    public function updateNLBTargetsAttribute(UpdateNLBTargetsAttributeRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new UpdateNLBTargetsAttributeResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * UpdateNetworkLoadBalancerAttribute - 更新负载均衡实例属性
     *
     * See also: https://docs.ucloud.cn/api/nlb-api/update_network_load_balancer_attribute
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "NLBId" => (string) 负载均衡实例的ID
     *     "Name" => (string) 负载均衡实例的名称
     *     "Tag" => (string) 负载均衡实例所属的业务组ID
     *     "Remark" => (string) 负载均衡实例的备注信息
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return UpdateNetworkLoadBalancerAttributeResponse
     * @throws UCloudException
     */
    public function updateNetworkLoadBalancerAttribute(UpdateNetworkLoadBalancerAttributeRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new UpdateNetworkLoadBalancerAttributeResponse($resp->toArray(), $resp->getRequestId());
    }
}
