import sanitizeHtml from 'sanitize-html';
export function safeRich(html:string):string {
 return sanitizeHtml(html,{
  allowedTags:['p','h2','h3','h4','strong','b','em','i','u','s','ul','ol','li','blockquote','br','a','hr'],
  allowedAttributes:{a:['href','title','rel']},
  allowedSchemes:['https','http','mailto'],
  allowProtocolRelative:false,
  transformTags:{a:(_tag,attrs)=>({tagName:'a',attribs:{...attrs,rel:'noopener noreferrer'}})},
  disallowedTagsMode:'discard'
 });
}
