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
use UCloud\NLB\Params\CreateNLBListenerParamHealthCheckConfig;

class CreateNLBListenerRequest extends Request
{
    public function __construct()
    {
        parent::__construct(["Action" => "CreateNLBListener"]);
        $this->markRequired("Region");
        $this->markRequired("NLBId");
        $this->markRequired("Protocol");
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
     * Protocol: 监听协议限定取值："TCP"/"UDP"
     *
     * @return string|null
     */
    public function getProtocol()
    {
        return $this->get("Protocol");
    }

    /**
     * Protocol: 监听协议限定取值："TCP"/"UDP"
     *
     * @param string $protocol
     */
    public function setProtocol($protocol)
    {
        $this->set("Protocol", $protocol);
    }

    /**
     * HealthCheckConfig:
     *
     * @return CreateNLBListenerParamHealthCheckConfig|null
     */
    public function getHealthCheckConfig()
    {
        return new CreateNLBListenerParamHealthCheckConfig($this->get("HealthCheckConfig"));
    }

    /**
     * HealthCheckConfig:
     *
     * @param CreateNLBListenerParamHealthCheckConfig $healthCheckConfig
     */
    public function setHealthCheckConfig(array $healthCheckConfig)
    {
        $this->set("HealthCheckConfig", $healthCheckConfig->getAll());
    }

    /**
     * Name: 监听器的名称限定字符长度：[1-255]限定特殊字符，仅支持：-_.默认值：listener
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 监听器的名称限定字符长度：[1-255]限定特殊字符，仅支持：-_.默认值：listener
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Remark: 监听器的备注信息限定字符长度：[0-255]
     *
     * @return string|null
     */
    public function getRemark()
    {
        return $this->get("Remark");
    }

    /**
     * Remark: 监听器的备注信息限定字符长度：[0-255]
     *
     * @param string $remark
     */
    public function setRemark($remark)
    {
        $this->set("Remark", $remark);
    }

    /**
     * StartPort: 端口范围的起始端口限定取值：[1-65535]默认值 1
     *
     * @return integer|null
     */
    public function getStartPort()
    {
        return $this->get("StartPort");
    }

    /**
     * StartPort: 端口范围的起始端口限定取值：[1-65535]默认值 1
     *
     * @param int $startPort
     */
    public function setStartPort($startPort)
    {
        $this->set("StartPort", $startPort);
    }

    /**
     * EndPort: 端口范围的结束端口限定取值：[1-65535]取值不小于起始端口默认值 65535
     *
     * @return integer|null
     */
    public function getEndPort()
    {
        return $this->get("EndPort");
    }

    /**
     * EndPort: 端口范围的结束端口限定取值：[1-65535]取值不小于起始端口默认值 65535
     *
     * @param int $endPort
     */
    public function setEndPort($endPort)
    {
        $this->set("EndPort", $endPort);
    }

    /**
     * Scheduler: 负载均衡算法限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin"默认值 "RoundRobin"
     *
     * @return string|null
     */
    public function getScheduler()
    {
        return $this->get("Scheduler");
    }

    /**
     * Scheduler: 负载均衡算法限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin"默认值 "RoundRobin"
     *
     * @param string $scheduler
     */
    public function setScheduler($scheduler)
    {
        $this->set("Scheduler", $scheduler);
    }

    /**
     * StickinessTimeout: 会话保持超时时间。单位：秒限定取值：[60-900]，0 表示不开启会话保持默认值60
     *
     * @return integer|null
     */
    public function getStickinessTimeout()
    {
        return $this->get("StickinessTimeout");
    }

    /**
     * StickinessTimeout: 会话保持超时时间。单位：秒限定取值：[60-900]，0 表示不开启会话保持默认值60
     *
     * @param int $stickinessTimeout
     */
    public function setStickinessTimeout($stickinessTimeout)
    {
        $this->set("StickinessTimeout", $stickinessTimeout);
    }

    /**
     * ForwardSrcIPMethod: 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     *
     * @return string|null
     */
    public function getForwardSrcIPMethod()
    {
        return $this->get("ForwardSrcIPMethod");
    }

    /**
     * ForwardSrcIPMethod: 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     *
     * @param string $forwardSrcIPMethod
     */
    public function setForwardSrcIPMethod($forwardSrcIPMethod)
    {
        $this->set("ForwardSrcIPMethod", $forwardSrcIPMethod);
    }
}
