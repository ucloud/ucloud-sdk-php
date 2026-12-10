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
namespace UCloud\Ipv6gw;

use UCloud\Core\Client;
use UCloud\Core\Exception\UCloudException;
use UCloud\Ipv6gw\Apis\AllocateIpv6InternetBandwidthRequest;
use UCloud\Ipv6gw\Apis\AllocateIpv6InternetBandwidthResponse;
use UCloud\Ipv6gw\Apis\CreateIpv6GatewayRequest;
use UCloud\Ipv6gw\Apis\CreateIpv6GatewayResponse;
use UCloud\Ipv6gw\Apis\DeleteIpv6GatewayRequest;
use UCloud\Ipv6gw\Apis\DeleteIpv6GatewayResponse;
use UCloud\Ipv6gw\Apis\DeleteIpv6InternetBandwidthRequest;
use UCloud\Ipv6gw\Apis\DeleteIpv6InternetBandwidthResponse;
use UCloud\Ipv6gw\Apis\DescribeIpv6GatewayAttributeRequest;
use UCloud\Ipv6gw\Apis\DescribeIpv6GatewayAttributeResponse;
use UCloud\Ipv6gw\Apis\DescribeIpv6GatewaysRequest;
use UCloud\Ipv6gw\Apis\DescribeIpv6GatewaysResponse;
use UCloud\Ipv6gw\Apis\ModifyIpv6InternetBandwidthRequest;
use UCloud\Ipv6gw\Apis\ModifyIpv6InternetBandwidthResponse;

/**
 * This client is used to call actions of **Ipv6gw** service
 */
class Ipv6gwClient extends Client
{

    /**
     * AllocateIpv6InternetBandwidth - 分配ipv6公网带宽
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/allocate_ipv6_internet_bandwidth
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "Ipv6AddressId" => (string) Ipv6地址ID
     *     "Bandwidth" => (integer) 出向带宽峰值。带宽值范围[1, 2000]
     *     "PayMode" => (string) 付费模式；默认值："Bandwidth"；枚举值："Bandwidth" -> 带宽计费
     *     "ChargeType" => (string) 付费方式；默认值："Month";枚举值："Dynamic" -> 按时付费，"Month" -> 月付，"Year" ->年付，"Day" -> 天付
     *     "VPCId" => (string) vpcId；与Ipv6GatewayId二选一必填
     *     "Ipv6GatewayId" => (string) ipv6网关ID；与VPCId二选一必填
     *     "Name" => (string) 资源名称；默认值："Ipv6InternetBandwidth"
     *     "Tag" => (string) 业务组名称；默认值："Default"
     *     "Remark" => (string) 备注
     *     "Quantity" => (integer) 购买数量；默认值：1。 月付时，此参数传0，代表了购买至月末。
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "InternetBandwidthId" => (string) 开通公网带宽后，对应的公网带宽实例 ID。
     *     "Ipv6Address" => (string) ipv6地址
     *     "Ipv6AddressId" => (string) ipv6地址ID
     * ]
     *
     * @return AllocateIpv6InternetBandwidthResponse
     * @throws UCloudException
     */
    public function allocateIpv6InternetBandwidth(AllocateIpv6InternetBandwidthRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new AllocateIpv6InternetBandwidthResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * CreateIpv6Gateway - 创建ipv6网关
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/create_ipv6_gateway
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "VPCId" => (string) ipv6网关所属的VPCID
     *     "Name" => (string) IPv6 网关的名称 默认值 Ipv6Gateway
     *     "Tag" => (string) 业务组名称；默认值："Default"
     *     "Remark" => (string)  IPv6 网关的备注信息。
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "Ipv6GatewayId" => (string) ipv6网关ID
     * ]
     *
     * @return CreateIpv6GatewayResponse
     * @throws UCloudException
     */
    public function createIpv6Gateway(CreateIpv6GatewayRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new CreateIpv6GatewayResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DeleteIpv6Gateway - 删除ipv6网关
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/delete_ipv6_gateway
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "Ipv6GatewayId" => (string) ipv6网关ID
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return DeleteIpv6GatewayResponse
     * @throws UCloudException
     */
    public function deleteIpv6Gateway(DeleteIpv6GatewayRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DeleteIpv6GatewayResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DeleteIpv6InternetBandwidth - 删除ipv6公网带宽
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/delete_ipv6_internet_bandwidth
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "InternetBandwidthId" => (string) ipv6公网带宽ID；与Ipv6AddressId二选一必填
     *     "Ipv6AddressId" => (string) ipv6 ID；与InternetBandwidthId二选一必填
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return DeleteIpv6InternetBandwidthResponse
     * @throws UCloudException
     */
    public function deleteIpv6InternetBandwidth(DeleteIpv6InternetBandwidthRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DeleteIpv6InternetBandwidthResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DescribeIpv6GatewayAttribute - 查看指定ipv6网关详情, 该接口仅返回能开启公网带宽的ipv6信息
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/describe_ipv6_gateway_attribute
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "Ipv6GatewayId" => (string) ipv6网关ID
     *     "ObjectType" => (string) ipv6地址绑定资源类型。传空则返回不按资源类型过滤。枚举值:"uhost" -> 云主机; "uni" -> 虚拟网卡; "alb" -> 应用型负载均衡; "nlb" -> 网络型负载均衡
     *     "Offset" => (integer) 列表起始位置偏移量，默认值为0
     *     "Limit" => (integer) 返回数据长度，默认值为20，最大值为100
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "Ipv6GatewayId" => (string) ipv6网关ID
     *     "Name" => (string) 名称
     *     "Tag" => (string) 业务组
     *     "Remark" => (string) 备注
     *     "VPCId" => (string) vpc ID
     *     "CreateTime" => (integer) 创建时间
     *     "TotalCount" => (integer) 总数
     *     "Ipv6AddressInfos" => (array<object>) 所有可出外网的ipv6地址信息[
     *         [
     *             "Ipv6AddressId" => (string) ipv6地址ID
     *             "Ipv6Address" => (string) ipv6地址
     *             "SubnetId" => (string) 子网ID
     *             "PayMode" => (string) 付费模式。枚举值："Bandwidth" -> 带宽计费
     *             "InternetBandwidthId" => (string) ipv6外网带宽Id
     *             "Bandwidth" => (integer) 带宽值
     *             "ObjectId" => (string) 绑定的资源ID
     *             "ObjectType" => (string) 绑定对象资源类型
     *             "ObjectName" => (string) 绑定对象名称
     *             "OperatorName" => (string) 线路名称。枚举值: "ChinaMobile" -> 移动; "BGP" -> BGP; "Unicom" -> 联通; "Telecom" -> 电信
     *             "ChargeType" => (string) 收费类型
     *             "Status" => (string) 状态。 枚举值:"Public" -> 已开启公网带宽; "Normal" -> 未开启公网带宽
     *             "ExpireTime" => (integer) 过期时间
     *             "Expire" => (string) 是否过期。 枚举值: "Expired" -> 过期; "UnExpired" -> 未过期; "UnKnown" -> 未知
     *             "AutoRenew" => (string) 是否自动续费。枚举值："Yes" -> 是; "No" -> 否; "UnKnown" -> 未知
     *         ]
     *     ]
     * ]
     *
     * @return DescribeIpv6GatewayAttributeResponse
     * @throws UCloudException
     */
    public function describeIpv6GatewayAttribute(DescribeIpv6GatewayAttributeRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DescribeIpv6GatewayAttributeResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * DescribeIpv6Gateways - ipv6网关列表
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/describe_ipv6_gateways
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "VPCId" => (string) vpc ID
     *     "Ipv6GatewayIds" => (array<string>) ipv6网关ID列表，最大长度为20。指定Ipv6GatewayIds查询时，将忽略其他条件
     *     "Offset" => (integer) 列表起始位置偏移量，默认值为0
     *     "Limit" => (integer) 返回数据长度，默认值为20，最大值为100
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     *     "TotalCount" => (integer) Ipv6Gateway总数。指定Ipv6GatewayIds / VPCId时，返回数量受限
     *     "Ipv6GatewayInfos" => (array<object>) ipv6网关信息列表[
     *         [
     *             "Ipv6GatewayId" => (string) ipv6 网关 ID
     *             "VPCId" => (string) vpc ID
     *             "Name" => (string) 名称
     *             "Tag" => (string) 业务组
     *             "Remark" => (string) 备注
     *             "CreateTime" => (integer) 创建时间
     *         ]
     *     ]
     * ]
     *
     * @return DescribeIpv6GatewaysResponse
     * @throws UCloudException
     */
    public function describeIpv6Gateways(DescribeIpv6GatewaysRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new DescribeIpv6GatewaysResponse($resp->toArray(), $resp->getRequestId());
    }

    /**
     * ModifyIpv6InternetBandwidth - 修改ipv6公网带宽值
     *
     * See also: https://docs.ucloud.cn/api/ipv6gw-api/modify_ipv6_internet_bandwidth
     *
     * Arguments:
     *
     * $args = [
     *     "Region" => (string) 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *     "ProjectId" => (string) 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *     "InternetBandwidthId" => (string) ipv6公网带宽Id；与Ipv6AddressId二选一必填
     *     "Ipv6AddressId" => (string) Ipv6地址 id；与InternetBandwidthId二选一必填
     *     "Bandwidth" => (integer) 要修改为的出向带宽峰值。带宽值范围[1, 2000]
     * ]
     *
     * Outputs:
     *
     * $outputs = [
     * ]
     *
     * @return ModifyIpv6InternetBandwidthResponse
     * @throws UCloudException
     */
    public function modifyIpv6InternetBandwidth(ModifyIpv6InternetBandwidthRequest $request = null)
    {
        $resp = $this->invoke($request);
        return new ModifyIpv6InternetBandwidthResponse($resp->toArray(), $resp->getRequestId());
    }
}
