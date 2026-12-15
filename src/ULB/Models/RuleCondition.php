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
namespace UCloud\ULB\Models;

use UCloud\Core\Response\Response;

class RuleCondition extends Response
{
    

    /**
     * Type: 匹配条件类型。限定枚举值：Host，Path，HostV2,PathV2,Header,QueryString,Method,Cookie,SourceIp
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->get("Type");
    }

    /**
     * Type: 匹配条件类型。限定枚举值：Host，Path，HostV2,PathV2,Header,QueryString,Method,Cookie,SourceIp
     *
     * @param string $type
     */
    public function setType($type)
    {
        $this->set("Type", $type);
    }

    /**
     * HostConfig: 域名相关配置。Type为Host时必填。具体结构详见 HostConfigSet
     *
     * @return HostConfigSet|null
     */
    public function getHostConfig()
    {
        return new HostConfigSet($this->get("HostConfig"));
    }

    /**
     * HostConfig: 域名相关配置。Type为Host时必填。具体结构详见 HostConfigSet
     *
     * @param HostConfigSet $hostConfig
     */
    public function setHostConfig(array $hostConfig)
    {
        $this->set("HostConfig", $hostConfig->getAll());
    }

    /**
     * PathConfig: 路径相关配置。Type为Path时必填。具体结构详见 PathConfigSet
     *
     * @return PathConfigSet|null
     */
    public function getPathConfig()
    {
        return new PathConfigSet($this->get("PathConfig"));
    }

    /**
     * PathConfig: 路径相关配置。Type为Path时必填。具体结构详见 PathConfigSet
     *
     * @param PathConfigSet $pathConfig
     */
    public function setPathConfig(array $pathConfig)
    {
        $this->set("PathConfig", $pathConfig->getAll());
    }

    /**
     * HostConfigV2: 域名相关配置。Type为HostV2时必填。具体结构详见 HostConfigV2
     *
     * @return HostConfigV2|null
     */
    public function getHostConfigV2()
    {
        return new HostConfigV2($this->get("HostConfigV2"));
    }

    /**
     * HostConfigV2: 域名相关配置。Type为HostV2时必填。具体结构详见 HostConfigV2
     *
     * @param HostConfigV2 $hostConfigV2
     */
    public function setHostConfigV2(array $hostConfigV2)
    {
        $this->set("HostConfigV2", $hostConfigV2->getAll());
    }

    /**
     * PathConfigV2: 路径相关配置。Type为PathV2时必填。具体结构详见 PathConfigV2
     *
     * @return PathConfigV2|null
     */
    public function getPathConfigV2()
    {
        return new PathConfigV2($this->get("PathConfigV2"));
    }

    /**
     * PathConfigV2: 路径相关配置。Type为PathV2时必填。具体结构详见 PathConfigV2
     *
     * @param PathConfigV2 $pathConfigV2
     */
    public function setPathConfigV2(array $pathConfigV2)
    {
        $this->set("PathConfigV2", $pathConfigV2->getAll());
    }

    /**
     * CookieConfig: cookie相关配置。Type为Cookie时必填。具体结构详见 CookieConfig
     *
     * @return CookieConfig|null
     */
    public function getCookieConfig()
    {
        return new CookieConfig($this->get("CookieConfig"));
    }

    /**
     * CookieConfig: cookie相关配置。Type为Cookie时必填。具体结构详见 CookieConfig
     *
     * @param CookieConfig $cookieConfig
     */
    public function setCookieConfig(array $cookieConfig)
    {
        $this->set("CookieConfig", $cookieConfig->getAll());
    }

    /**
     * HeaderConfig: header相关配置。Type为Header时必填。具体结构详见 HeaderConfig
     *
     * @return HeaderConfig|null
     */
    public function getHeaderConfig()
    {
        return new HeaderConfig($this->get("HeaderConfig"));
    }

    /**
     * HeaderConfig: header相关配置。Type为Header时必填。具体结构详见 HeaderConfig
     *
     * @param HeaderConfig $headerConfig
     */
    public function setHeaderConfig(array $headerConfig)
    {
        $this->set("HeaderConfig", $headerConfig->getAll());
    }

    /**
     * MethodConfig: Method相关配置。Type为Method时必填。具体结构详见 MethodConfig
     *
     * @return MethodConfig|null
     */
    public function getMethodConfig()
    {
        return new MethodConfig($this->get("MethodConfig"));
    }

    /**
     * MethodConfig: Method相关配置。Type为Method时必填。具体结构详见 MethodConfig
     *
     * @param MethodConfig $methodConfig
     */
    public function setMethodConfig(array $methodConfig)
    {
        $this->set("MethodConfig", $methodConfig->getAll());
    }

    /**
     * QueryStringConfig: QueryString相关配置。Type为QueryString时必填。具体结构详见 QueryStringConfig
     *
     * @return QueryStringConfig|null
     */
    public function getQueryStringConfig()
    {
        return new QueryStringConfig($this->get("QueryStringConfig"));
    }

    /**
     * QueryStringConfig: QueryString相关配置。Type为QueryString时必填。具体结构详见 QueryStringConfig
     *
     * @param QueryStringConfig $queryStringConfig
     */
    public function setQueryStringConfig(array $queryStringConfig)
    {
        $this->set("QueryStringConfig", $queryStringConfig->getAll());
    }

    /**
     * SourceIpConfig: SourceIp相关配置。Type为SourceIp时必填。具体结构详见 SourceIpConfig
     *
     * @return SourceIpConfig|null
     */
    public function getSourceIpConfig()
    {
        return new SourceIpConfig($this->get("SourceIpConfig"));
    }

    /**
     * SourceIpConfig: SourceIp相关配置。Type为SourceIp时必填。具体结构详见 SourceIpConfig
     *
     * @param SourceIpConfig $sourceIpConfig
     */
    public function setSourceIpConfig(array $sourceIpConfig)
    {
        $this->set("SourceIpConfig", $sourceIpConfig->getAll());
    }
}
