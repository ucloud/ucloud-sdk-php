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
namespace UCloud\UAIModelverse\Apis;

use UCloud\Core\Request\Request;

class BatchUpdateUMInferAPIKeyRequest extends Request
{
    public function __construct()
    {
        parent::__construct(["Action" => "BatchUpdateUMInferAPIKey"]);
        $this->markRequired("Region");
        $this->markRequired("Zone");
        $this->markRequired("KeyIds");
        $this->markRequired("ModelverseDisabled");
        $this->markRequired("SandBoxDisabled");
        $this->markRequired("DailyLimitAmount");
        $this->markRequired("MonthlyLimitAmount");
        $this->markRequired("GrantAllModels");
        $this->markRequired("GrantedModels");
        $this->markRequired("IPWhitelist");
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
     * Zone: 可用区。参见 [可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *
     * @return string|null
     */
    public function getZone()
    {
        return $this->get("Zone");
    }

    /**
     * Zone: 可用区。参见 [可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *
     * @param string $zone
     */
    public function setZone($zone)
    {
        $this->set("Zone", $zone);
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
     * KeyIds: keyid列表
     *
     * @return string[]|null
     */
    public function getKeyIds()
    {
        return $this->get("KeyIds");
    }

    /**
     * KeyIds: keyid列表
     *
     * @param string[] $keyIds
     */
    public function setKeyIds(array $keyIds)
    {
        $this->set("KeyIds", $keyIds);
    }

    /**
     * ModelverseDisabled: 是否modelverse可用 0: 启用 1: 禁用
     *
     * @return integer|null
     */
    public function getModelverseDisabled()
    {
        return $this->get("ModelverseDisabled");
    }

    /**
     * ModelverseDisabled: 是否modelverse可用 0: 启用 1: 禁用
     *
     * @param int $modelverseDisabled
     */
    public function setModelverseDisabled($modelverseDisabled)
    {
        $this->set("ModelverseDisabled", $modelverseDisabled);
    }

    /**
     * SandBoxDisabled: 是否沙盒可用 0: 启用 1: 禁用
     *
     * @return integer|null
     */
    public function getSandBoxDisabled()
    {
        return $this->get("SandBoxDisabled");
    }

    /**
     * SandBoxDisabled: 是否沙盒可用 0: 启用 1: 禁用
     *
     * @param int $sandBoxDisabled
     */
    public function setSandBoxDisabled($sandBoxDisabled)
    {
        $this->set("SandBoxDisabled", $sandBoxDisabled);
    }

    /**
     * DailyLimitAmount: 日限额，单位随用户所在渠道。126渠道单位为美元
     *
     * @return string|null
     */
    public function getDailyLimitAmount()
    {
        return $this->get("DailyLimitAmount");
    }

    /**
     * DailyLimitAmount: 日限额，单位随用户所在渠道。126渠道单位为美元
     *
     * @param string $dailyLimitAmount
     */
    public function setDailyLimitAmount($dailyLimitAmount)
    {
        $this->set("DailyLimitAmount", $dailyLimitAmount);
    }

    /**
     * MonthlyLimitAmount: 月限额，单位随用户所在渠道。126渠道单位为美元
     *
     * @return string|null
     */
    public function getMonthlyLimitAmount()
    {
        return $this->get("MonthlyLimitAmount");
    }

    /**
     * MonthlyLimitAmount: 月限额，单位随用户所在渠道。126渠道单位为美元
     *
     * @param string $monthlyLimitAmount
     */
    public function setMonthlyLimitAmount($monthlyLimitAmount)
    {
        $this->set("MonthlyLimitAmount", $monthlyLimitAmount);
    }

    /**
     * GrantAllModels: 全部模型访问开关，开启不受 GrantedModels 参数控制，关闭只能访问 GrantedModels 中添加模型
     *
     * @return boolean|null
     */
    public function getGrantAllModels()
    {
        return $this->get("GrantAllModels");
    }

    /**
     * GrantAllModels: 全部模型访问开关，开启不受 GrantedModels 参数控制，关闭只能访问 GrantedModels 中添加模型
     *
     * @param boolean $grantAllModels
     */
    public function setGrantAllModels($grantAllModels)
    {
        $this->set("GrantAllModels", $grantAllModels);
    }

    /**
     * GrantedModels: 授权模型，内容为数组格式。当 GrantAllModels 为false时 当前key只可访问数组中模型。例：["deepseek-ai/DeepSeek-V3.2-Think"]
     *
     * @return string|null
     */
    public function getGrantedModels()
    {
        return $this->get("GrantedModels");
    }

    /**
     * GrantedModels: 授权模型，内容为数组格式。当 GrantAllModels 为false时 当前key只可访问数组中模型。例：["deepseek-ai/DeepSeek-V3.2-Think"]
     *
     * @param string $grantedModels
     */
    public function setGrantedModels($grantedModels)
    {
        $this->set("GrantedModels", $grantedModels);
    }

    /**
     * IPWhitelist: ip白名单，换行分割的多组ip。支持IPv4和网段,输入后回车生效,最多100个, 示例: ﻿ 192.168.1.1 192.168.1.10-192.168.1.100 192.168.1.10/24
     *
     * @return string|null
     */
    public function getIPWhitelist()
    {
        return $this->get("IPWhitelist");
    }

    /**
     * IPWhitelist: ip白名单，换行分割的多组ip。支持IPv4和网段,输入后回车生效,最多100个, 示例: ﻿ 192.168.1.1 192.168.1.10-192.168.1.100 192.168.1.10/24
     *
     * @param string $ipWhitelist
     */
    public function setIPWhitelist($ipWhitelist)
    {
        $this->set("IPWhitelist", $ipWhitelist);
    }

    /**
     * InferenceLogEnabled: 是否开启推理日志
     *
     * @return integer|null
     */
    public function getInferenceLogEnabled()
    {
        return $this->get("InferenceLogEnabled");
    }

    /**
     * InferenceLogEnabled: 是否开启推理日志
     *
     * @param int $inferenceLogEnabled
     */
    public function setInferenceLogEnabled($inferenceLogEnabled)
    {
        $this->set("InferenceLogEnabled", $inferenceLogEnabled);
    }

    /**
     * QuotaAlertEmails: 统一告警邮箱列表，最多 3 个;string[]
     *
     * @return string|null
     */
    public function getQuotaAlertEmails()
    {
        return $this->get("QuotaAlertEmails");
    }

    /**
     * QuotaAlertEmails: 统一告警邮箱列表，最多 3 个;string[]
     *
     * @param string $quotaAlertEmails
     */
    public function setQuotaAlertEmails($quotaAlertEmails)
    {
        $this->set("QuotaAlertEmails", $quotaAlertEmails);
    }

    /**
     * PerKeyQuotas: 逐 key 覆盖配置。若提供，len(PerKeyQuotas) 必须等于 Count，否则 400,PerKeyQuotaConfig[]
     *
     * @return string|null
     */
    public function getPerKeyQuotas()
    {
        return $this->get("PerKeyQuotas");
    }

    /**
     * PerKeyQuotas: 逐 key 覆盖配置。若提供，len(PerKeyQuotas) 必须等于 Count，否则 400,PerKeyQuotaConfig[]
     *
     * @param string $perKeyQuotas
     */
    public function setPerKeyQuotas($perKeyQuotas)
    {
        $this->set("PerKeyQuotas", $perKeyQuotas);
    }
}
