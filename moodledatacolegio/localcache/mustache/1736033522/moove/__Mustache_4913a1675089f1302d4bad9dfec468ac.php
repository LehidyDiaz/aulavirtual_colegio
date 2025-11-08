<?php

class __Mustache_4913a1675089f1302d4bad9dfec468ac extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        if ($partial = $this->mustache->loadPartial('theme_moove/head')) {
            $buffer .= $partial->renderInternal($context);
        }
        $buffer .= $indent . '
';
        $buffer .= $indent . '<body ';
        $value = $this->resolveValue($context->find('bodyattributes'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '>
';
        if ($partial = $this->mustache->loadPartial('theme_moove/accessibilitybar')) {
            $buffer .= $partial->renderInternal($context);
        }
        $buffer .= $indent . '
';
        if ($partial = $this->mustache->loadPartial('core/local/toast/wrapper')) {
            $buffer .= $partial->renderInternal($context);
        }
        $buffer .= $indent . '<div id="page-wrapper" class="d-print-block">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    ';
        $value = $this->resolveValue($context->findDot('output.standard_top_of_body_html'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '
';
        if ($partial = $this->mustache->loadPartial('theme_moove/navbar')) {
            $buffer .= $partial->renderInternal($context, $indent . '    ');
        }
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div id="page" data-region="mainpage" data-usertour="scroller" class="drawers drag-container">
';
        $buffer .= $indent . '        <div id="topofscroll" class="main-inner">
';
        $buffer .= $indent . '            <div id="page-content" class="d-print-block">
';
        $buffer .= $indent . '                <div id="region-main-box">
';
        $buffer .= $indent . '                    <div class="row">
';
        $value = $context->find('user');
        $buffer .= $this->section11eaebac4726346ae64d38e1eddfb174($context, $indent, $value);
        $buffer .= $indent . '                        <div class="';
        $value = $context->find('user');
        $buffer .= $this->sectionD2b661a362fd2090ef97cd3953a0d1c3($context, $indent, $value);
        $value = $context->find('user');
        if (empty($value)) {
            
            $buffer .= 'col-md-12';
        }
        $buffer .= '">
';
        $buffer .= $indent . '                            <section id="region-main" aria-label="';
        $value = $context->find('str');
        $buffer .= $this->section6b403a6a78537640b9e04a931aeb6463($context, $indent, $value);
        $buffer .= '">
';
        $buffer .= $indent . '                                ';
        $value = $this->resolveValue($context->findDot('output.main_content'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '                            </section>
';
        $buffer .= $indent . '                        </div>
';
        $buffer .= $indent . '                    </div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '
';
        if ($partial = $this->mustache->loadPartial('theme_moove/footer')) {
            $buffer .= $partial->renderInternal($context, $indent . '        ');
        }
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '    ';
        $value = $this->resolveValue($context->findDot('output.standard_after_main_region_html'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '</body>
';
        $buffer .= $indent . '</html>
';
        $value = $context->find('js');
        $buffer .= $this->section991d18a4140417311d3485810254d863($context, $indent, $value);

        return $buffer;
    }

    private function sectionA8ab6db25e8c3bb3f76481de7e1718cf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                                   id="{{{id}}}"
                                                   data-userid="{{{data-userid}}}"
                                                   data-is-contact="{{{data-is-contact}}}"
                                                   data-currentuserid="{{{data-currentuserid}}}"
                                                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                                   id="';
                $value = $this->resolveValue($context->find('id'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                                   data-userid="';
                $value = $this->resolveValue($context->find('data-userid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                                   data-is-contact="';
                $value = $this->resolveValue($context->find('data-is-contact'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $buffer .= $indent . '                                                   data-currentuserid="';
                $value = $this->resolveValue($context->find('data-currentuserid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5978deaff0d2efbf930768e282afc79e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                            <a role="button" href="{{{url}}}" class="{{{class}}}"
                                                {{#linkattributes}}
                                                   id="{{{id}}}"
                                                   data-userid="{{{data-userid}}}"
                                                   data-is-contact="{{{data-is-contact}}}"
                                                   data-currentuserid="{{{data-currentuserid}}}"
                                                {{/linkattributes}}
                                            >
                                                <i class="{{{icon}}}" title="{{{title}}}" aria-label="{{{title}}}"></i>
                                                {{{title}}}
                                            </a>
                                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                            <a role="button" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" class="';
                $value = $this->resolveValue($context->find('class'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"
';
                $value = $context->find('linkattributes');
                $buffer .= $this->sectionA8ab6db25e8c3bb3f76481de7e1718cf($context, $indent, $value);
                $buffer .= $indent . '                                            >
';
                $buffer .= $indent . '                                                <i class="';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" title="';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" aria-label="';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"></i>
';
                $buffer .= $indent . '                                                ';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '                                            </a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section851d0d3000ac05d943f38125cd524f0d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'editmyprofile';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'editmyprofile';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1072895ca7f610d9771cfaca99dff027(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                        <a href="{{{editprofileurl}}}" class="btn btn-sm btn-primary btn-block my-2"><i class="fa fa-edit"></i> {{#str}}editmyprofile{{/str}}</a>
                                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                        <a href="';
                $value = $this->resolveValue($context->find('editprofileurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" class="btn btn-sm btn-primary btn-block my-2"><i class="fa fa-edit"></i> ';
                $value = $context->find('str');
                $buffer .= $this->section851d0d3000ac05d943f38125cd524f0d($context, $indent, $value);
                $buffer .= '</a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDb1423a6e6a10993544f977030c62a97(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'aboutme, theme_moove';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'aboutme, theme_moove';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE1a169fb77823f65dae12b46da988616(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                            <hr>

                                            <h6>{{#str}}aboutme, theme_moove{{/str}}</h6>

                                            <div class="userdescription">{{{userdescription}}}</div>

                                            <hr>
                                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                                            <hr>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                            <h6>';
                $value = $context->find('str');
                $buffer .= $this->sectionDb1423a6e6a10993544f977030c62a97($context, $indent, $value);
                $buffer .= '</h6>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                            <div class="userdescription">';
                $value = $this->resolveValue($context->find('userdescription'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                            <hr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section11eaebac4726346ae64d38e1eddfb174(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            <div class="col-md-4">
                                <div class="card card-body card-profile">
                                    <div class="userpicture">
                                        <img src="{{{userpicture}}}" alt="{{{userfullname}}}">
                                    </div>

                                    <h3>{{{userfullname}}}</h3>

                                    <div class="headerbuttons">
                                        {{#headerbuttons}}
                                            <a role="button" href="{{{url}}}" class="{{{class}}}"
                                                {{#linkattributes}}
                                                   id="{{{id}}}"
                                                   data-userid="{{{data-userid}}}"
                                                   data-is-contact="{{{data-is-contact}}}"
                                                   data-currentuserid="{{{data-currentuserid}}}"
                                                {{/linkattributes}}
                                            >
                                                <i class="{{{icon}}}" title="{{{title}}}" aria-label="{{{title}}}"></i>
                                                {{{title}}}
                                            </a>
                                        {{/headerbuttons}}
                                    </div>

                                    {{#editprofileurl}}
                                        <a href="{{{editprofileurl}}}" class="btn btn-sm btn-primary btn-block my-2"><i class="fa fa-edit"></i> {{#str}}editmyprofile{{/str}}</a>
                                    {{/editprofileurl}}

                                    <div class="userinfo my-2">
                                        {{#userdescription}}
                                            <hr>

                                            <h6>{{#str}}aboutme, theme_moove{{/str}}</h6>

                                            <div class="userdescription">{{{userdescription}}}</div>

                                            <hr>
                                        {{/userdescription}}
                                    </div>
                                </div>
                            </div>
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                            <div class="col-md-4">
';
                $buffer .= $indent . '                                <div class="card card-body card-profile">
';
                $buffer .= $indent . '                                    <div class="userpicture">
';
                $buffer .= $indent . '                                        <img src="';
                $value = $this->resolveValue($context->find('userpicture'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" alt="';
                $value = $this->resolveValue($context->find('userfullname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                                    </div>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                    <h3>';
                $value = $this->resolveValue($context->find('userfullname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</h3>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                    <div class="headerbuttons">
';
                $value = $context->find('headerbuttons');
                $buffer .= $this->section5978deaff0d2efbf930768e282afc79e($context, $indent, $value);
                $buffer .= $indent . '                                    </div>
';
                $buffer .= $indent . '
';
                $value = $context->find('editprofileurl');
                $buffer .= $this->section1072895ca7f610d9771cfaca99dff027($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '                                    <div class="userinfo my-2">
';
                $value = $context->find('userdescription');
                $buffer .= $this->sectionE1a169fb77823f65dae12b46da988616($context, $indent, $value);
                $buffer .= $indent . '                                    </div>
';
                $buffer .= $indent . '                                </div>
';
                $buffer .= $indent . '                            </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD2b661a362fd2090ef97cd3953a0d1c3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'col-md-8';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'col-md-8';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section6b403a6a78537640b9e04a931aeb6463(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'content';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'content';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section991d18a4140417311d3485810254d863(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    M.util.js_pending(\'theme_boost/loader\');
    require([\'theme_boost/loader\'], function(Loader) {
        M.util.js_complete(\'theme_boost/loader\');
    });
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '    M.util.js_pending(\'theme_boost/loader\');
';
                $buffer .= $indent . '    require([\'theme_boost/loader\'], function(Loader) {
';
                $buffer .= $indent . '        M.util.js_complete(\'theme_boost/loader\');
';
                $buffer .= $indent . '    });
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
