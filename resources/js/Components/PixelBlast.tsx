import React, { useEffect, useRef } from 'react';
import * as THREE from 'three';

type Props = { color?: string; pixelSize?: number; patternScale?: number; patternDensity?: number; speed?: number; edgeFade?: number; className?: string };

const fragment = `
precision highp float;
uniform vec3 uColor; uniform vec2 uResolution; uniform float uTime;
uniform float uPixelSize; uniform float uScale; uniform float uDensity; uniform float uEdgeFade;
float hash(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5453);}
void main(){
  vec2 p=gl_FragCoord.xy/uResolution; vec2 cell=floor(gl_FragCoord.xy/uPixelSize);
  float noise=hash(floor(cell/2.0)+floor(uTime*.08));
  vec2 origin=vec2(.23,.52); float dist=length((p-origin)*vec2(1.15,1.0));
  float field=1.0-smoothstep(.08,.78,dist); field*=1.0-smoothstep(.54,.96,p.x);
  float wave=.5+.5*sin(uTime*.35+dist*uScale*15.0);
  float on=step(noise,clamp(field*(.72+wave*.28)*uDensity,0.0,1.0));
  float edge=smoothstep(0.0,uEdgeFade,min(min(p.x,p.y),min(1.0-p.x,1.0-p.y)));
  gl_FragColor=vec4(uColor,on*edge*.82);
}`;

export default function PixelBlast({color='#B497CF',pixelSize=5,patternScale=2,patternDensity=1,speed=.5,edgeFade=.25,className}:Props){
  const ref=useRef<HTMLDivElement>(null);
  useEffect(()=>{
    const container=ref.current;
    if(!container || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let renderer:THREE.WebGLRenderer;
    try{renderer=new THREE.WebGLRenderer({alpha:true,antialias:false,powerPreference:'low-power'});}catch{return;}
    const scene=new THREE.Scene(); const camera=new THREE.Camera();
    const material=new THREE.ShaderMaterial({vertexShader:'void main(){gl_Position=vec4(position,1.0);}',fragmentShader:fragment,transparent:true,depthWrite:false,uniforms:{uColor:{value:new THREE.Color(color)},uResolution:{value:new THREE.Vector2()},uTime:{value:0},uPixelSize:{value:pixelSize},uScale:{value:patternScale},uDensity:{value:patternDensity},uEdgeFade:{value:edgeFade}}});
    const mesh=new THREE.Mesh(new THREE.PlaneGeometry(2,2),material); scene.add(mesh); renderer.setPixelRatio(Math.min(devicePixelRatio,1.5)); renderer.setClearAlpha(0); container.appendChild(renderer.domElement);
    let raf=0; let visible=true; const clock=new THREE.Clock();
    const resize=()=>{const w=container.clientWidth||1,h=container.clientHeight||1;renderer.setSize(w,h,false);material.uniforms.uResolution.value.set(renderer.domElement.width,renderer.domElement.height);};
    const observer=new ResizeObserver(resize); observer.observe(container); resize();
    const visibility=new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;}); visibility.observe(container);
    const animate=()=>{if(visible){material.uniforms.uTime.value=clock.getElapsedTime()*speed;renderer.render(scene,camera);}raf=requestAnimationFrame(animate);}; raf=requestAnimationFrame(animate);
    return()=>{cancelAnimationFrame(raf);observer.disconnect();visibility.disconnect();mesh.geometry.dispose();material.dispose();renderer.dispose();renderer.domElement.remove();};
  },[color,pixelSize,patternScale,patternDensity,speed,edgeFade]);
  return <div ref={ref} aria-hidden="true" className={`pointer-events-none absolute inset-0 overflow-hidden ${className??''}`}/>;
}
