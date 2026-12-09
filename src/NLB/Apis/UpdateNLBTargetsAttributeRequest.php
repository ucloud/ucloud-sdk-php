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
use UCloud\NLB\Params\UpdateNLBTargetsAttributeParamTargets;

class UpdateNLBTargetsAttributeRequest extends Request
{
    public function __construct()
    {
        parent::__construct(["Action" => "UpdateNLBTargetsAttribute"]);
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
     * ListenerId: 监听器的ID
     *
     * @return string|null
     */
    public function getListenerId()
    {
        return $this->get("ListenerId");
    }

    /**
     * ListenerId: 监听器的ID
     *
     * @param string $listenerId
     */
    public function setListenerId($listenerId)
    {
        $this->set("ListenerId", $listenerId);
    }

    /**
     * Targets:
     *
     * @return UpdateNLBTargetsAttributeParamTargets[]|null
     */
    public function getTargets()
    {
        $items = $this->get("Targets");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new UpdateNLBTargetsAttributeParamTargets($item));
        }
        return $result;
    }

    /**
     * Targets:
     *
     * @param UpdateNLBTargetsAttributeParamTargets[] $targets
     */
    public function setTargets(array $targets)
    {
        $result = [];
        foreach ($targets as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }
}
