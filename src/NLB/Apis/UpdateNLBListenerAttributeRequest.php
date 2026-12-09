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
namespace UCloud\NLB\Apis;

use UCloud\Core\Request\Request;
use UCloud\NLB\Params\UpdateNLBListenerAttributeParamHealthCheckConfig;

class UpdateNLBListenerAttributeRequest extends Request
{
    public function __construct()
    {
        parent::__construct(["Action" => "UpdateNLBListenerAttribute"]);
        $this->markRequired("Region");
        $this->markRequired("NLBId");
        $this->markRequired("ListenerId");
    }

    

    /**
     * Region: 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *
     * @return string|null
     */
    public function getRegion()
    {
        return $this->get("Region");
    }

    /**
     * Region: 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *
     * @param string $region
     */
    public function setRegion($region)
    {
        $this->set("Region", $region);
    }

    /**
     * ProjectId: 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *
     * @return string|null
     */
    public function getProjectId()
    {
        return $this->get("ProjectId");
    }

    /**
     * ProjectId: 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *
     * @param string $projectId
     */
    public function setProjectId($projectId)
    {
        $this->set("ProjectId", $projectId);
    }

    /**
     * NLBId: 负载均衡实例的ID
     *
     * @return string|null
     */
    public function getNLBId()
    {
        return $this->get("NLBId");
    }

    /**
     * NLBId: 负载均衡实例的ID
     *
     * @param string $nlbId
     */
    public function setNLBId($nlbId)
    {
        $this->set("NLBId", $nlbId);
    }

    /**
     * ListenerId: 负载均衡实例的ID
     *
     * @return string|null
     */
    public function getListenerId()
    {
        return $this->get("ListenerId");
    }

    /**
     * ListenerId: 负载均衡实例的ID
     *
     * @param string $listenerId
     */
    public function setListenerId($listenerId)
    {
        $this->set("ListenerId", $listenerId);
    }

    /**
     * Name: 监听器的名称
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 监听器的名称
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Remark: 监听器的备注信息
     *
     * @return string|null
     */
    public function getRemark()
    {
        return $this->get("Remark");
    }

    /**
     * Remark: 监听器的备注信息
     *
     * @param string $remark
     */
    public function setRemark($remark)
    {
        $this->set("Remark", $remark);
    }

    /**
     * StartPort: 端口范围的起始端口 限定取值：[1-65535] 默认值 1，只有全端口模式支持修改
     *
     * @return integer|null
     */
    public function getStartPort()
    {
        return $this->get("StartPort");
    }

    /**
     * StartPort: 端口范围的起始端口 限定取值：[1-65535] 默认值 1，只有全端口模式支持修改
     *
     * @param int $startPort
     */
    public function setStartPort($startPort)
    {
        $this->set("StartPort", $startPort);
    }

    /**
     * EndPort: 端口范围的结束端口 限定取值：[1-65535] 取值不小于起始端口 默认值 65535，只有全端口模式支持修改
     *
     * @return integer|null
     */
    public function getEndPort()
    {
        return $this->get("EndPort");
    }

    /**
     * EndPort: 端口范围的结束端口 限定取值：[1-65535] 取值不小于起始端口 默认值 65535，只有全端口模式支持修改
     *
     * @param int $endPort
     */
    public function setEndPort($endPort)
    {
        $this->set("EndPort", $endPort);
    }

    /**
     * Scheduler: 负载均衡算法 限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin" 默认值 "RoundRobin"
     *
     * @return string|null
     */
    public function getScheduler()
    {
        return $this->get("Scheduler");
    }

    /**
     * Scheduler: 负载均衡算法 限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin" 默认值 "RoundRobin"
     *
     * @param string $scheduler
     */
    public function setScheduler($scheduler)
    {
        $this->set("Scheduler", $scheduler);
    }

    /**
     * StickinessTimeout: 会话保持超时时间。单位：秒说明：限定取值：[60-900]，0 表示不开启会话保持默认值60
     *
     * @return integer|null
     */
    public function getStickinessTimeout()
    {
        return $this->get("StickinessTimeout");
    }

    /**
     * StickinessTimeout: 会话保持超时时间。单位：秒说明：限定取值：[60-900]，0 表示不开启会话保持默认值60
     *
     * @param int $stickinessTimeout
     */
    public function setStickinessTimeout($stickinessTimeout)
    {
        $this->set("StickinessTimeout", $stickinessTimeout);
    }

    /**
     * ForwardSrcIPMethod: 传递源 IP 方法。限定取值："" / "None" / "Toa"，空字符串和 None 代表关闭。
     *
     * @return string|null
     */
    public function getForwardSrcIPMethod()
    {
        return $this->get("ForwardSrcIPMethod");
    }

    /**
     * ForwardSrcIPMethod: 传递源 IP 方法。限定取值："" / "None" / "Toa"，空字符串和 None 代表关闭。
     *
     * @param string $forwardSrcIPMethod
     */
    public function setForwardSrcIPMethod($forwardSrcIPMethod)
    {
        $this->set("ForwardSrcIPMethod", $forwardSrcIPMethod);
    }

    /**
     * HealthCheckConfig:
     *
     * @return UpdateNLBListenerAttributeParamHealthCheckConfig|null
     */
    public function getHealthCheckConfig()
    {
        return new UpdateNLBListenerAttributeParamHealthCheckConfig($this->get("HealthCheckConfig"));
    }

    /**
     * HealthCheckConfig:
     *
     * @param UpdateNLBListenerAttributeParamHealthCheckConfig $healthCheckConfig
     */
    public function setHealthCheckConfig(array $healthCheckConfig)
    {
        $this->set("HealthCheckConfig", $healthCheckConfig->getAll());
    }
}
