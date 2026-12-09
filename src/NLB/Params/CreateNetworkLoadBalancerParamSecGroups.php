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
namespace UCloud\NLB\Params;

use UCloud\Core\Request\Request;

class CreateNetworkLoadBalancerParamSecGroups extends Request
{
    

    /**
     * SecGroupId: 安全规则选择 SecGroup 后，改值必须填入，为安全组ID
     *
     * @return string|null
     */
    public function getSecGroupId()
    {
        return $this->get("SecGroupId");
    }

    /**
     * SecGroupId: 安全规则选择 SecGroup 后，改值必须填入，为安全组ID
     *
     * @param string $secGroupId
     */
    public function setSecGroupId($secGroupId)
    {
        $this->set("SecGroupId", $secGroupId);
    }

    /**
     * Name: 安全规则选择 SecGroup 后，改值必须填入，为安全组名称
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 安全规则选择 SecGroup 后，改值必须填入，为安全组名称
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Priority: 安全规则选择 SecGroup 后，改值必须填入，为安全组优先级，限定取值 [1, 5]，数值越小优先级越高
     *
     * @return integer|null
     */
    public function getPriority()
    {
        return $this->get("Priority");
    }

    /**
     * Priority: 安全规则选择 SecGroup 后，改值必须填入，为安全组优先级，限定取值 [1, 5]，数值越小优先级越高
     *
     * @param int $priority
     */
    public function setPriority($priority)
    {
        $this->set("Priority", $priority);
    }
}
