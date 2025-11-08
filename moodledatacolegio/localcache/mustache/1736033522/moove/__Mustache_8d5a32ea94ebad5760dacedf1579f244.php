<?php

class __Mustache_8d5a32ea94ebad5760dacedf1579f244 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $value = $context->find('url');
        $buffer .= $this->sectionA01163b9b707c0bf1e117a1ff5080d11($context, $indent, $value);

        return $buffer;
    }

    private function section3b5d181b764a30c01282a9da18d536b7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '{{{modname}}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $this->resolveValue($context->find('modname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5fb8f4873e24cc08353dc61cdb42dc9f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' activityicon, moodle, {{{pluginname}}} ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' activityicon, moodle, ';
                $value = $this->resolveValue($context->find('pluginname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= ' ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7d20b7b0a7e3b66a689f68621c072b7b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        <div class="text-uppercase small">
                            {{{pluginname}}}
                        </div>
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        <div class="text-uppercase small">
';
                $buffer .= $indent . '                            ';
                $value = $this->resolveValue($context->find('pluginname'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '                        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section45c109bd7fb499e62e622ea7cbd2df85(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            {{$ core/inplace_editable }}
                                {{> core/inplace_editable }}
                            {{/ core/inplace_editable }}
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $blockFunction = $context->findInBlock('core/inplace_editable');
                if (is_callable($blockFunction)) {
                    $buffer .= call_user_func($blockFunction, $context);
                } else {
                    if ($partial = $this->mustache->loadPartial('core/inplace_editable')) {
                        $buffer .= $partial->renderInternal($context, $indent . '                                ');
                    }
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD6d280d706c12f17c5d02b0a5c098721(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        {{! In moodle 4.0 - 4.2 the template was different }}
        <div class="activity-instance d-flex flex-column">
            <div class="activitytitle media {{textclasses}} modtype_{{modname}} position-relative align-self-start">
                <div class="activityiconcontainer {{purpose}} courseicon align-self-start me-3">
                    <img src="{{{icon}}}" class="activityicon {{iconclass}}"
                         alt="{{#ismoodle40}}{{{modname}}}{{/ismoodle40}}{{^ismoodle40}}{{#cleanstr}} activityicon, moodle, {{{pluginname}}} {{/cleanstr}}{{/ismoodle40}}"
                    >
                </div>
                <div class="media-body align-self-center">
                    {{#showpluginname}}
                        <div class="text-uppercase small">
                            {{{pluginname}}}
                        </div>
                    {{/showpluginname}}
                    <div class="activityname">
                        {{#activityname}}
                            {{$ core/inplace_editable }}
                                {{> core/inplace_editable }}
                            {{/ core/inplace_editable }}
                        {{/activityname}}
                    </div>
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
                
                $buffer .= $indent . '        <div class="activity-instance d-flex flex-column">
';
                $buffer .= $indent . '            <div class="activitytitle media ';
                $value = $this->resolveValue($context->find('textclasses'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' modtype_';
                $value = $this->resolveValue($context->find('modname'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' position-relative align-self-start">
';
                $buffer .= $indent . '                <div class="activityiconcontainer ';
                $value = $this->resolveValue($context->find('purpose'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= ' courseicon align-self-start me-3">
';
                $buffer .= $indent . '                    <img src="';
                $value = $this->resolveValue($context->find('icon'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" class="activityicon ';
                $value = $this->resolveValue($context->find('iconclass'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"
';
                $buffer .= $indent . '                         alt="';
                $value = $context->find('ismoodle40');
                $buffer .= $this->section3b5d181b764a30c01282a9da18d536b7($context, $indent, $value);
                $value = $context->find('ismoodle40');
                if (empty($value)) {
                    
                    $value = $context->find('cleanstr');
                    $buffer .= $this->section5fb8f4873e24cc08353dc61cdb42dc9f($context, $indent, $value);
                }
                $buffer .= '"
';
                $buffer .= $indent . '                    >
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '                <div class="media-body align-self-center">
';
                $value = $context->find('showpluginname');
                $buffer .= $this->section7d20b7b0a7e3b66a689f68621c072b7b($context, $indent, $value);
                $buffer .= $indent . '                    <div class="activityname">
';
                $value = $context->find('activityname');
                $buffer .= $this->section45c109bd7fb499e62e622ea7cbd2df85($context, $indent, $value);
                $buffer .= $indent . '                    </div>
';
                $buffer .= $indent . '                </div>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section33145795cb50a579cf759a38dc789f0a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            {{$ format_tiles/local/content/cm/cmicon }}
                {{> format_tiles/local/content/cm/cmicon }}
            {{/ format_tiles/local/content/cm/cmicon }}
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $blockFunction = $context->findInBlock('format_tiles/local/content/cm/cmicon');
                if (is_callable($blockFunction)) {
                    $buffer .= call_user_func($blockFunction, $context);
                } else {
                    if ($partial = $this->mustache->loadPartial('format_tiles/local/content/cm/cmicon')) {
                        $buffer .= $partial->renderInternal($context, $indent . '                ');
                    }
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFde0509e669148849da5031585807be2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                                {{! We use the core template for non subtiles if user is editing, so modals will not be launched}}
                                {{$ core/inplace_editable }}
                                    {{> core/inplace_editable }}
                                {{/ core/inplace_editable }}
                            ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $blockFunction = $context->findInBlock('core/inplace_editable');
                if (is_callable($blockFunction)) {
                    $buffer .= call_user_func($blockFunction, $context);
                } else {
                    if ($partial = $this->mustache->loadPartial('core/inplace_editable')) {
                        $buffer .= $partial->renderInternal($context, $indent . '                                    ');
                    }
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section87a0f7ffade61f84a629dcdc419c23cf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = ' data-action="launch-tiles-cm-modal"';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= ' data-action="launch-tiles-cm-modal"';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section51eabf329550844f214040e61bf950f5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            {{#editing}}
                                {{! We use the core template for non subtiles if user is editing, so modals will not be launched}}
                                {{$ core/inplace_editable }}
                                    {{> core/inplace_editable }}
                                {{/ core/inplace_editable }}
                            {{/editing}}
                            {{^editing}}
                                {{! If user is not editing, we use this for non subtiles as we need to add data-action for modal launch}}
                                <a href="{{url}}"{{#modalType}} data-action="launch-tiles-cm-modal"{{/modalType}} class="aalink stretched-link" onclick="{{onclick}}"><span class="instancename">{{{cmtitle}}}</span></a>
                            {{/editing}}
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('editing');
                $buffer .= $this->sectionFde0509e669148849da5031585807be2($context, $indent, $value);
                $value = $context->find('editing');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                                <a href="';
                    $value = $this->resolveValue($context->find('url'), $context);
                    $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                    $buffer .= '"';
                    $value = $context->find('modalType');
                    $buffer .= $this->section87a0f7ffade61f84a629dcdc419c23cf($context, $indent, $value);
                    $buffer .= ' class="aalink stretched-link" onclick="';
                    $value = $this->resolveValue($context->find('onclick'), $context);
                    $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                    $buffer .= '"><span class="instancename">';
                    $value = $this->resolveValue($context->find('cmtitle'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '</span></a>
';
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0513fb18bfb6879aac6e946c5e4073c9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                            {{$ core_courseformat/local/content/cm/activitybadge }}
                                {{> core_courseformat/local/content/cm/activitybadge }}
                            {{/ core_courseformat/local/content/cm/activitybadge }}
                        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $blockFunction = $context->findInBlock('core_courseformat/local/content/cm/activitybadge');
                if (is_callable($blockFunction)) {
                    $buffer .= call_user_func($blockFunction, $context);
                } else {
                    if ($partial = $this->mustache->loadPartial('core_courseformat/local/content/cm/activitybadge')) {
                        $buffer .= $partial->renderInternal($context, $indent . '                                ');
                    }
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA01163b9b707c0bf1e117a1ff5080d11(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{#ismoodle42minus}}
        {{! In moodle 4.0 - 4.2 the template was different }}
        <div class="activity-instance d-flex flex-column">
            <div class="activitytitle media {{textclasses}} modtype_{{modname}} position-relative align-self-start">
                <div class="activityiconcontainer {{purpose}} courseicon align-self-start me-3">
                    <img src="{{{icon}}}" class="activityicon {{iconclass}}"
                         alt="{{#ismoodle40}}{{{modname}}}{{/ismoodle40}}{{^ismoodle40}}{{#cleanstr}} activityicon, moodle, {{{pluginname}}} {{/cleanstr}}{{/ismoodle40}}"
                    >
                </div>
                <div class="media-body align-self-center">
                    {{#showpluginname}}
                        <div class="text-uppercase small">
                            {{{pluginname}}}
                        </div>
                    {{/showpluginname}}
                    <div class="activityname">
                        {{#activityname}}
                            {{$ core/inplace_editable }}
                                {{> core/inplace_editable }}
                            {{/ core/inplace_editable }}
                        {{/activityname}}
                    </div>
                </div>
            </div>
        </div>
    {{/ismoodle42minus}}
    {{^ismoodle42minus}}
    {{! Icon }}
        {{#activityicon}}
            {{$ format_tiles/local/content/cm/cmicon }}
                {{> format_tiles/local/content/cm/cmicon }}
            {{/ format_tiles/local/content/cm/cmicon }}
        {{/activityicon}}

        {{! Name & Badge}}
        <div class="activity-name-area activity-instance d-flex flex-column me-2 ">
            <div class="activitytitle media {{textclasses}} modtype_{{modname}} position-relative align-self-start">
                <div class="media-body align-self-center">
                    <div class="activityname">
                        {{#activityname}}
                            {{#editing}}
                                {{! We use the core template for non subtiles if user is editing, so modals will not be launched}}
                                {{$ core/inplace_editable }}
                                    {{> core/inplace_editable }}
                                {{/ core/inplace_editable }}
                            {{/editing}}
                            {{^editing}}
                                {{! If user is not editing, we use this for non subtiles as we need to add data-action for modal launch}}
                                <a href="{{url}}"{{#modalType}} data-action="launch-tiles-cm-modal"{{/modalType}} class="aalink stretched-link" onclick="{{onclick}}"><span class="instancename">{{{cmtitle}}}</span></a>
                            {{/editing}}
                        {{/activityname}}
                        {{#activitybadge}}
                            {{$ core_courseformat/local/content/cm/activitybadge }}
                                {{> core_courseformat/local/content/cm/activitybadge }}
                            {{/ core_courseformat/local/content/cm/activitybadge }}
                        {{/activitybadge}}
                    </div>
                </div>
            </div>
        </div>
    {{/ismoodle42minus}}
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('ismoodle42minus');
                $buffer .= $this->sectionD6d280d706c12f17c5d02b0a5c098721($context, $indent, $value);
                $value = $context->find('ismoodle42minus');
                if (empty($value)) {
                    
                    $value = $context->find('activityicon');
                    $buffer .= $this->section33145795cb50a579cf759a38dc789f0a($context, $indent, $value);
                    $buffer .= $indent . '
';
                    $buffer .= $indent . '        <div class="activity-name-area activity-instance d-flex flex-column me-2 ">
';
                    $buffer .= $indent . '            <div class="activitytitle media ';
                    $value = $this->resolveValue($context->find('textclasses'), $context);
                    $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                    $buffer .= ' modtype_';
                    $value = $this->resolveValue($context->find('modname'), $context);
                    $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                    $buffer .= ' position-relative align-self-start">
';
                    $buffer .= $indent . '                <div class="media-body align-self-center">
';
                    $buffer .= $indent . '                    <div class="activityname">
';
                    $value = $context->find('activityname');
                    $buffer .= $this->section51eabf329550844f214040e61bf950f5($context, $indent, $value);
                    $value = $context->find('activitybadge');
                    $buffer .= $this->section0513fb18bfb6879aac6e946c5e4073c9($context, $indent, $value);
                    $buffer .= $indent . '                    </div>
';
                    $buffer .= $indent . '                </div>
';
                    $buffer .= $indent . '            </div>
';
                    $buffer .= $indent . '        </div>
';
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
