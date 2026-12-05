export const repositorySlug = value => typeof value === "string" &&
  /^[a-z0-9][a-z0-9-]*\/[a-z0-9_][a-z0-9_.-]*$/i.test(value);

export const projectPath = value => typeof value === "string" && value.length <= 240 &&
  /^[a-z0-9_./-]+$/i.test(value) && value.split("/").every(part =>
    part && !/^\./.test(part) && !/[. ]$/.test(part)) && !/^AGENTS\.md$/i.test(value);

export function parseProjectProfile(value) {
  const paths = value?.proposalPaths;
  if (value?.version !== 1 || !repositorySlug(value.repository) ||
    (value.documentationOnly === true ? paths !== undefined :
      !Array.isArray(paths) || paths.length < 1 || paths.length > 100 ||
      !paths.every(projectPath) || new Set(paths).size !== paths.length)) {
    throw Error("Invalid factory project profile.");
  }
  return { repository: value.repository, documentationOnly: value.documentationOnly === true,
    proposalPaths: paths };
}

export function assertProjectRepository(brief, profile) {
  if (brief?.repository !== profile.repository) throw Error("The task repository does not match the project profile.");
}

export function assertProjectPaths(paths, allowPath) {
  if (!Array.isArray(paths) || !paths.length || !paths.every(allowPath)) {
    throw Error("The task contains files outside the configured project scope.");
  }
}
